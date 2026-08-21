<?php

namespace App\Jobs;

use App\Events\V1\ReorderPointReached;
use App\Models\V1\InventoryStock;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class CheckReorderPoints implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        InventoryStock::query()
            ->whereColumn('quantity_available', '<=', 'reorder_point')
            ->with(['assetType', 'warehouse'])
            ->chunkById(200, static function ($stocks): void {
                foreach ($stocks as $stock) {
                    ReorderPointReached::dispatch($stock);
                }
            });
    }
}
