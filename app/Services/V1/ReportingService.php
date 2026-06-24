<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\WorkOrder;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use App\Models\V1\MaintenanceRecord;
use App\Models\V1\SoftwareLicense;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportingService
{
    /**
     * Asset Summary Report
     */
    public static function getAssetSummary(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = Asset::query();

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Fixed: Convert enum to string before using as array key
        $byStatus = Asset::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(fn ($item) => [
                'status' => $item->status instanceof \BackedEnum ? $item->status->value : $item->status,
                'total' => $item->total,
            ])
            ->pluck('total', 'status')
            ->toArray();

        $byCategory = Asset::select('asset_categories.name', DB::raw('count(*) as total'))
            ->join('asset_categories', 'assets.category_id', '=', 'asset_categories.id')
            ->groupBy('asset_categories.name')
            ->get()
            ->pluck('total', 'name')
            ->toArray();


        return [
            'total' => $query->count(),
            'by_status' => $byStatus,
            'by_category' => $byCategory,
            'total_value' => $query->sum('purchase_cost'),
            'depreciated_value' => $query->sum('current_value'),
        ];
    }

    /**
     * Work Order Report
     */
    public static function getWorkOrderReport(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = WorkOrder::query();

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }


        $byStatus = WorkOrder::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(fn ($item) => [
                'status' => $item->status instanceof \BackedEnum ? $item->status->value : $item->status,
                'total' => $item->total,
            ])
            ->pluck('total', 'status')
            ->toArray();

        $byPriority = WorkOrder::select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->get()
            ->pluck('total', 'priority')
            ->toArray();

        $byType = WorkOrder::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->pluck('total', 'type')
            ->toArray();

        return [
            'total' => $query->count(),
            'by_status' => $byStatus,
            'by_priority' => $byPriority,
            'by_type' => $byType,
            'sla_met' => WorkOrder::whereNotNull('sla_resolve_by')
                ->whereRaw('completed_at <= sla_resolve_by')
                ->count(),
            'sla_breached' => WorkOrder::whereNotNull('sla_resolve_by')
                ->whereRaw('completed_at > sla_resolve_by')
                ->count(),
        ];
    }

    /**
     * Inventory Report
     */
    public static function getInventoryReport(): array
    {
        $stocks = InventoryStock::with(['assetType', 'warehouse'])->get();

        return [
            'total_items' => $stocks->sum('quantity_on_hand'),
            'total_value' => $stocks->sum(function ($stock) {
                return $stock->quantity_on_hand * ($stock->unit_cost ?? 0);
            }),
            'by_warehouse' => $stocks->groupBy('warehouse.name')
                ->map(function ($items) {
                    return [
                        'quantity' => $items->sum('quantity_on_hand'),
                        'value' => $items->sum(function ($stock) {
                            return $stock->quantity_on_hand * ($stock->unit_cost ?? 0);
                        }),
                    ];
                }),
            'below_reorder' => $stocks->filter(function ($stock) {
                return $stock->quantity_on_hand <= $stock->reorder_point;
            })->count(),
            'top_items' => $stocks->sortByDesc('quantity_on_hand')
                ->take(10)
                ->map(fn ($stock) => [
                    'name' => $stock->assetType->name,
                    'quantity' => $stock->quantity_on_hand,
                    'value' => $stock->quantity_on_hand * ($stock->unit_cost ?? 0),
                ]),
        ];
    }

    /**
     * Maintenance Report
     */
    public static function getMaintenanceReport(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = MaintenanceRecord::query();

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return [
            'total' => $query->count(),
            'by_type' => MaintenanceRecord::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get()
                ->pluck('total', 'type'),
            'by_status' => MaintenanceRecord::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status'),
            'total_cost' => $query->sum('total_cost'),
            'avg_downtime' => $query->avg('downtime_minutes'),
        ];
    }

    /**
     * License Report
     */
    public static function getLicenseReport(): array
    {
        $licenses = SoftwareLicense::with(['vendor'])->get();
        $byStatus = SoftwareLicense::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(fn ($item) => [
                'status' => $item->status instanceof \BackedEnum ? $item->status->value : $item->status,
                'total' => $item->total,
            ])
            ->pluck('total', 'status')
            ->toArray();
        return [
            'total' => $licenses->count(),
            'total_seats' => $licenses->sum('total_seats'),
            'used_seats' => $licenses->sum('used_seats'),
            'available_seats' => $licenses->sum('available_seats'),
            'by_status' => $byStatus,
            'expiring_soon' => SoftwareLicense::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', now()->addDays(30))
                ->count(),
            'expired' => SoftwareLicense::whereDate('expiry_date', '<', now())->count(),
        ];
    }

    /**
     * Trend Analysis
     */
    public static function getTrendAnalysis(string $type, int $months = 6): Collection
    {
        $dates = collect();

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $dates->push($month->format('Y-m'));
        }

        return match ($type) {
            'assets_created' => $dates->map(function ($month) {
                return [
                    'month' => $month,
                    'count' => Asset::whereYear('created_at', substr($month, 0, 4))
                        ->whereMonth('created_at', substr($month, 5, 2))
                        ->count(),
                ];
            }),
            'work_orders_created' => $dates->map(function ($month) {
                return [
                    'month' => $month,
                    'count' => WorkOrder::whereYear('created_at', substr($month, 0, 4))
                        ->whereMonth('created_at', substr($month, 5, 2))
                        ->count(),
                ];
            }),
            'maintenance_cost' => $dates->map(function ($month) {
                return [
                    'month' => $month,
                    'total' => MaintenanceRecord::whereYear('created_at', substr($month, 0, 4))
                        ->whereMonth('created_at', substr($month, 5, 2))
                        ->sum('total_cost'),
                ];
            }),
            'inventory_value' => $dates->map(function ($month) {
                $stock = InventoryStock::with(['assetType'])->get();
                return [
                    'month' => $month,
                    'total' => $stock->sum(function ($s) {
                        return $s->quantity_on_hand * ($s->unit_cost ?? 0);
                    }),
                ];
            }),
            default => collect(),
        };
    }

    /**
     * Export Data to CSV
     */
    public static function exportToCsv(array $data, string $filename, array $headers = []): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $callback = function () use ($data, $headers) {
            $handle = fopen('php://output', 'w');

            // Write headers
            if (!empty($headers)) {
                fputcsv($handle, $headers);
            } else {
                // Use first row keys as headers
                if (!empty($data) && is_array($data[0] ?? null)) {
                    fputcsv($handle, array_keys($data[0]));
                }
            }

            // Write data
            foreach ($data as $row) {
                fputcsv($handle, is_array($row) ? $row : (array) $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}.csv",
        ]);
    }

    /**
     * Export to JSON
     */
    public static function exportToJson(array $data, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $path = storage_path("app/temp/{$filename}.json");
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
        return response()->download($path)->deleteFileAfterSend(true);
    }

    /**
     * Scheduled report generation (for email)
     */
    public static function generateScheduledReport(string $type, array $params = []): array
    {
        return match ($type) {
            'asset_summary' => self::getAssetSummary(
                $params['date_from'] ?? null,
                $params['date_to'] ?? null
            ),
            'work_order_summary' => self::getWorkOrderReport(
                $params['date_from'] ?? null,
                $params['date_to'] ?? null
            ),
            'inventory_summary' => self::getInventoryReport(),
            'maintenance_summary' => self::getMaintenanceReport(
                $params['date_from'] ?? null,
                $params['date_to'] ?? null
            ),
            'license_summary' => self::getLicenseReport(),
            default => [],
        };
    }
}
