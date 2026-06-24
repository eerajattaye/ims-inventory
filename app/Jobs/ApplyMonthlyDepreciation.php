<?php

namespace App\Jobs;

use App\Models\V1\Asset;
use App\Services\V1\DepreciationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ApplyMonthlyDepreciation implements ShouldQueue
{
    use Dispatchable;

    public function handle(): void
    {
        $assets = Asset::where('is_active', true)
            ->whereNotNull('depreciation_method')
            ->whereHas('depreciationSchedule', fn($q) => $q->where('is_active', true))
            ->get();

        foreach ($assets as $asset) {
            DepreciationService::applyMonthly($asset);
        }
    }
}
