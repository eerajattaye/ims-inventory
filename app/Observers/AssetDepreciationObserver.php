<?php

namespace App\Observers;

use App\Models\V1\Asset;
use App\Services\V1\DepreciationService;

class AssetDepreciationObserver
{
    /** @var array<int, string> */
    private const array FINANCIAL_FIELDS = [
        'purchase_cost',
        'salvage_value',
        'useful_life_months',
        'depreciation_method',
        'purchase_date',
        'deployment_date',
    ];

    public function saved(Asset $asset): void
    {
        if (! $asset->depreciation_method || $asset->purchase_cost === null) {
            return;
        }

        if ($asset->wasRecentlyCreated || $asset->wasChanged(self::FINANCIAL_FIELDS)) {
            DepreciationService::generate($asset);
        }
    }
}
