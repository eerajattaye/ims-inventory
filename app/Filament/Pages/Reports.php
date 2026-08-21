<?php

namespace App\Filament\Pages;

use App\Models\V1\Asset;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Models\V1\Location;
use App\Models\V1\MaintenanceRecord;
use App\Models\V1\ProcurementOrder;
use App\Models\V1\Vendor;
use App\Models\V1\WorkOrder;
use App\Services\V1\ReportingService;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class Reports extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Reports';

    protected string $view = 'filament.pages.reports';

    public string $activeReport = 'assets';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public ?string $status = null;

    public ?string $contextId = null;

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        if (! array_key_exists($this->activeReport, $this->availableReports())) {
            $this->activeReport = array_key_first($this->availableReports());
        }
    }

    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->is_active;
    }

    public function selectReport(string $report): void
    {
        abort_unless(array_key_exists($report, $this->availableReports()), 403);

        $this->activeReport = $report;
        $this->status = null;
        $this->contextId = null;
    }

    public function clearFilters(): void
    {
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->status = null;
        $this->contextId = null;
    }

    public function exportCsv(): StreamedResponse
    {
        abort_unless(array_key_exists($this->activeReport, $this->availableReports()), 403);

        $rows = $this->reportRows(false)->map(fn (array $row): array => collect($row)
            ->map(fn ($value) => $value instanceof BackedEnum ? $value->value : $value)
            ->all());

        return ReportingService::exportToCsv(
            $rows->values()->all(),
            $this->activeReport.'-report-'.now()->format('Y-m-d-His'),
        );
    }

    /** @return array<string, string> */
    public function availableReports(): array
    {
        $operational = [
            'inventory' => 'Inventory Stock',
            'maintenance' => 'Maintenance',
            'work_orders' => 'Work Orders & SLA',
        ];

        if (! Auth::user()?->isAdmin() && ! Auth::user()?->isManager()) {
            return $operational;
        }

        return [
            'assets' => 'Asset Register & Valuation',
            ...$operational,
            'procurement' => 'Procurement Spend',
        ];
    }

    /** @return array<string, string> */
    public function contextOptions(): array
    {
        return match ($this->activeReport) {
            'assets', 'maintenance', 'work_orders' => Location::query()->orderBy('name')->pluck('name', 'id')->all(),
            'inventory' => InventoryWarehouse::query()->orderBy('name')->pluck('name', 'id')->all(),
            'procurement' => Vendor::query()->orderBy('name')->pluck('name', 'id')->all(),
            default => [],
        };
    }

    public function contextLabel(): string
    {
        return match ($this->activeReport) {
            'inventory' => 'Warehouse',
            'procurement' => 'Vendor',
            default => 'Location',
        };
    }

    /** @return array<int, string> */
    public function statusOptions(): array
    {
        $model = match ($this->activeReport) {
            'assets' => Asset::class,
            'maintenance' => MaintenanceRecord::class,
            'work_orders' => WorkOrder::class,
            'procurement' => ProcurementOrder::class,
            default => null,
        };

        if (! $model) {
            return [];
        }

        return $model::query()->select('status')->distinct()->pluck('status')
            ->mapWithKeys(function ($status): array {
                $value = $status instanceof BackedEnum ? $status->value : (string) $status;

                return [$value => str($value)->replace('_', ' ')->title()->toString()];
            })->all();
    }

    protected function getViewData(): array
    {
        return [
            'reports' => $this->availableReports(),
            'contextOptions' => $this->contextOptions(),
            'contextLabel' => $this->contextLabel(),
            'statusOptions' => $this->statusOptions(),
            'rows' => $this->reportRows(),
            'summary' => $this->summary(),
        ];
    }

    protected function reportRows(bool $limit = true): Collection
    {
        $query = $this->reportQuery();

        if ($limit) {
            $query->limit(100);
        }

        return match ($this->activeReport) {
            'assets' => $query->get()->map(fn (Asset $asset): array => [
                'Asset Tag' => $asset->asset_tag,
                'Name' => $asset->name,
                'Type' => $asset->assetType?->name,
                'Category' => $asset->category?->name,
                'Location' => $asset->location?->name,
                'Status' => $this->enumValue($asset->status),
                'Purchase Cost' => (float) ($asset->purchase_cost ?? 0),
                'Book Value' => (float) ($asset->current_value ?? 0),
                'Purchased' => $asset->purchase_date?->format('Y-m-d'),
            ]),
            'inventory' => $query->get()->map(fn (InventoryStock $stock): array => [
                'Warehouse' => $stock->warehouse?->name,
                'Item Type' => $stock->assetType?->name,
                'On Hand' => $stock->quantity_on_hand,
                'Reserved' => $stock->quantity_reserved,
                'Available' => $stock->quantity_available,
                'Reorder Point' => $stock->reorder_point,
                'Unit Cost' => (float) ($stock->unit_cost ?? 0),
                'Stock Value' => (float) ($stock->quantity_on_hand * ($stock->unit_cost ?? 0)),
            ]),
            'maintenance' => $query->get()->map(fn (MaintenanceRecord $record): array => [
                'Asset Tag' => $record->asset?->asset_tag,
                'Asset' => $record->asset?->name,
                'Location' => $record->asset?->location?->name,
                'Type' => $this->enumValue($record->type),
                'Status' => $this->enumValue($record->status),
                'Scheduled' => $record->scheduled_at?->format('Y-m-d H:i'),
                'Completed' => $record->completed_at?->format('Y-m-d H:i'),
                'Cost' => (float) $record->total_cost,
                'Downtime (minutes)' => $record->downtime_minutes,
            ]),
            'work_orders' => $query->get()->map(fn (WorkOrder $order): array => [
                'Work Order' => $order->work_order_number,
                'Title' => $order->title,
                'Location' => $order->location?->name,
                'Type' => $this->enumValue($order->type),
                'Priority' => $this->enumValue($order->priority),
                'Status' => $this->enumValue($order->status),
                'Assigned To' => $order->assignedToUser?->name,
                'Due' => $order->due_at?->format('Y-m-d H:i'),
                'SLA' => $this->slaLabel($order),
                'Actual Cost' => (float) ($order->actual_cost ?? 0),
            ]),
            'procurement' => $query->get()->map(fn (ProcurementOrder $order): array => [
                'Order Number' => $order->order_number,
                'Vendor' => $order->vendor?->name,
                'Type' => $this->enumValue($order->type),
                'Status' => $this->enumValue($order->status),
                'Order Date' => $order->order_date?->format('Y-m-d'),
                'Expected Delivery' => $order->expected_delivery_date?->format('Y-m-d'),
                'Currency' => $order->currency,
                'Total Cost' => (float) $order->total_cost,
            ]),
            default => collect(),
        };
    }

    protected function reportQuery(): Builder
    {
        $query = match ($this->activeReport) {
            'assets' => Asset::query()->with(['assetType', 'category', 'location']),
            'inventory' => InventoryStock::query()->with(['warehouse', 'assetType']),
            'maintenance' => MaintenanceRecord::query()->with(['asset.location']),
            'work_orders' => WorkOrder::query()->with(['location', 'assignedToUser']),
            'procurement' => ProcurementOrder::query()->with('vendor'),
            default => abort(404),
        };

        if ($this->dateFrom) {
            $query->whereDate($query->getModel()->getTable().'.created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate($query->getModel()->getTable().'.created_at', '<=', $this->dateTo);
        }

        if ($this->status && $this->activeReport !== 'inventory') {
            $query->where('status', $this->status);
        }

        if ($this->contextId) {
            match ($this->activeReport) {
                'assets', 'work_orders' => $query->where('location_id', $this->contextId),
                'maintenance' => $query->whereHas('asset', fn (Builder $asset) => $asset->where('location_id', $this->contextId)),
                'inventory' => $query->where('warehouse_id', $this->contextId),
                'procurement' => $query->where('vendor_id', $this->contextId),
                default => null,
            };
        }

        return $query->latest($query->getModel()->getTable().'.created_at');
    }

    /** @return array<string, int|float|string> */
    protected function summary(): array
    {
        $rows = $this->reportRows(false);

        return match ($this->activeReport) {
            'assets' => [
                'Records' => $rows->count(),
                'Purchase Value' => $rows->sum('Purchase Cost'),
                'Book Value' => $rows->sum('Book Value'),
            ],
            'inventory' => [
                'Stock Lines' => $rows->count(),
                'Units On Hand' => $rows->sum('On Hand'),
                'Stock Value' => $rows->sum('Stock Value'),
            ],
            'maintenance' => [
                'Records' => $rows->count(),
                'Total Cost' => $rows->sum('Cost'),
                'Downtime (minutes)' => $rows->sum('Downtime (minutes)'),
            ],
            'work_orders' => [
                'Work Orders' => $rows->count(),
                'SLA Met' => $rows->where('SLA', 'Met')->count(),
                'SLA Breached' => $rows->where('SLA', 'Breached')->count(),
            ],
            'procurement' => [
                'Orders' => $rows->count(),
                'Total Spend' => $rows->sum('Total Cost'),
                'Vendors' => $rows->pluck('Vendor')->filter()->unique()->count(),
            ],
            default => [],
        };
    }

    protected function enumValue(mixed $value): string
    {
        $value = $value instanceof BackedEnum ? $value->value : (string) $value;

        return str($value)->replace('_', ' ')->title()->toString();
    }

    protected function slaLabel(WorkOrder $order): string
    {
        if (! $order->sla_resolve_by) {
            return 'Not Set';
        }

        $resolvedAt = $order->completed_at ?? now();

        return $resolvedAt->lte($order->sla_resolve_by) ? 'Met' : 'Breached';
    }
}
