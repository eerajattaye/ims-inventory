<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\Warranty;
use App\Enums\V1\WarrantyStatus;
use App\Events\V1\WarrantyExpired;

class WarrantyService
{
    public static function checkAndUpdate(Asset $asset): bool
    {
        $asset->warranties()
            ->where('status', WarrantyStatus::ACTIVE->value)
            ->where('end_date', '<', now())
            ->each(static function (Warranty $warranty): void {
                $warranty->checkAndUpdateStatus();
                event(new WarrantyExpired($warranty->fresh()));
            });

        return $asset->warranties()
            ->where('status', WarrantyStatus::ACTIVE->value)
            ->where('end_date', '>=', now())
            ->exists();
    }

    public static function checkAll(): void
    {
        Warranty::where('status', WarrantyStatus::ACTIVE->value)
            ->where('end_date', '<', now())
            ->each(static function (Warranty $warranty): void {
                $warranty->checkAndUpdateStatus();
                event(new WarrantyExpired($warranty->fresh()));
            });
    }
}
