<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\Warranty;

class WarrantyService
{
    public static function checkAndUpdate(Asset $asset): bool
    {
        // event(new WarrantyExpired($asset->warranties()->first()));
        return $asset->warranties()
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->exists();
    }

    public static function checkAll(): void
    {
        Warranty::where('status', 'active')
            ->where('end_date', '<', now())
            ->each(fn($w) => self::checkAndUpdate($w));
    }
}
