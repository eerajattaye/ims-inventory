<?php

namespace App\Jobs;

use App\Models\V1\Asset;
use App\Services\V1\DepreciationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class ApplyMonthlyDepreciation implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 3;

    public int $timeout = 900;

    /** @var array<int, int> */
    public array $backoff = [30, 120, 600];

    public function handle(): void
    {
        Asset::query()->where('is_active', true)
            ->whereNotNull('depreciation_method')
            ->whereHas('depreciationSchedule', fn ($query) => $query->where('is_active', true))
            ->chunkById(100, static function ($assets): void {
                foreach ($assets as $asset) {
                    DepreciationService::applyMonthly($asset);
                }
            });
    }
}
