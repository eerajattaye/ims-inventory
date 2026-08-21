<?php

namespace App\Services\V1;

use App\Enums\V1\AlertSeverity;
use App\Enums\V2\AlertStatus;
use App\Models\V1\Alert;

class AlertService
{
    public static function create(array $data): Alert
    {
        return Alert::create(array_merge([
            'status' => AlertStatus::ACTIVE->value,
            'triggered_at' => now(),
        ], $data));
    }

    public static function lowStock($stock): Alert
    {
        $alert = Alert::where('alert_type', 'low_stock')
            ->where('alert_data->stock_id', $stock->id)
            ->where('status', AlertStatus::ACTIVE->value)
            ->first();
        $data = [
            'alert_type' => 'low_stock',
            'severity' => AlertSeverity::HIGH->value,
            'title' => 'Low Stock Alert',
            'message' => "Stock for {$stock->assetType->name} is below reorder point.",
            'alert_data' => [
                'stock_id' => $stock->id,
                'warehouse_id' => $stock->warehouse_id,
                'asset_type_id' => $stock->asset_type_id,
                'quantity_available' => $stock->quantity_available,
                'reorder_point' => $stock->reorder_point,
            ],
        ];

        if ($alert) {
            $alert->update($data);
            return $alert;
        }

        return self::create($data);
    }

    public static function slaBreach($workOrder, string $type): Alert
    {
        $alert = Alert::where('alert_type', 'sla_breach')
            ->where('alert_data->work_order_id', $workOrder->id)
            ->where('alert_data->sla_type', $type)
            ->where('status', AlertStatus::ACTIVE->value)
            ->first();
        $data = [
            'asset_id' => $workOrder->asset_id,
            'alert_type' => 'sla_breach',
            'severity' => AlertSeverity::HIGH->value,
            'title' => 'SLA Breach',
            'message' => "Work order {$workOrder->work_order_number} breached {$type} SLA.",
            'alert_data' => [
                'work_order_id' => $workOrder->id,
                'sla_type' => $type,
            ],
        ];

        if ($alert) {
            $alert->update($data);
            return $alert;
        }

        return self::create($data);
    }

    public static function maintenanceDue($asset): Alert
    {
        return Alert::updateOrCreate(
            [
                'asset_id' => $asset->id,
                'alert_type' => 'maintenance_due',
                'status' => AlertStatus::ACTIVE->value,
            ],
            [
                'severity' => AlertSeverity::MEDIUM->value,
                'title' => 'Asset Maintenance Due',
                'message' => "Maintenance is due for {$asset->name} ({$asset->asset_tag}).",
                'alert_data' => [
                    'next_maintenance_date' => $asset->next_maintenance_date?->toDateString(),
                ],
                'triggered_at' => now(),
                'is_recurring' => true,
            ]
        );
    }

    public static function syncLicenseSeats($license): ?Alert
    {
        $query = Alert::where('alert_type', 'license_low_seats')
            ->where('alert_data->license_id', $license->id)
            ->where('status', AlertStatus::ACTIVE->value);

        if ($license->available_seats >= 5) {
            $query->update([
                'status' => AlertStatus::RESOLVED->value,
                'resolved_at' => now(),
            ]);

            return null;
        }

        $data = [
            'severity' => AlertSeverity::HIGH->value,
            'title' => 'Software License Seats Running Low',
            'message' => "{$license->name} has {$license->available_seats} seat(s) remaining.",
            'alert_data' => [
                'license_id' => $license->id,
                'available_seats' => $license->available_seats,
                'total_seats' => $license->total_seats,
                'used_seats' => $license->used_seats,
            ],
            'triggered_at' => now(),
            'is_recurring' => true,
        ];

        if ($alert = $query->first()) {
            $alert->update($data);
            return $alert;
        }

        return self::create(array_merge($data, ['alert_type' => 'license_low_seats']));
    }
}
