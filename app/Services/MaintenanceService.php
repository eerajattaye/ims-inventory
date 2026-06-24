<?php

namespace App\Services;

use App\Models\V1\Asset;
use Carbon\Carbon;

class MaintenanceService
{
    public static function calculateNextMaintenanceDate(Asset $asset): ?string
    {
        if (!$asset->maintenance_interval_days) return null;
        $last = $asset->last_maintenance_date ?? $asset->deployment_date ?? $asset->purchase_date;
        if (!$last) return null;
        return Carbon::parse($last)->addDays($asset->maintenance_interval_days)->toDateString();
    }

    public static function updateNextMaintenanceDate(Asset $asset): void
    {
        $next = self::calculateNextMaintenanceDate($asset);
        if ($next) {
            $asset->next_maintenance_date = $next;
            $asset->saveQuietly();
        }
    }
}
