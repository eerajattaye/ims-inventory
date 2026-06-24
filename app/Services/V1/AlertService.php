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
        return self::create([
//            'asset_type_id' => $stock->asset_type_id,
            'alert_type' => 'low_stock',
            'severity' => AlertSeverity::HIGH->value,
            'title' => 'Low Stock Alert',
            'message' => "Stock for {$stock->assetType->name} is below reorder point.",
        ]);
    }
}
