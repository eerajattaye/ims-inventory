<?php

namespace App\Jobs;

use App\Events\V1\ReorderPointReached;
use App\Models\V1\InventoryStock;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class CheckReorderPoints implements ShouldQueue
{
    use Queueable, Dispatchable;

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
        $stocks = InventoryStock::whereRaw('quantity_on_hand <= reorder_point')->get();
        foreach ($stocks as $stock) {
            event(new ReorderPointReached($stock));
        }
    }
}
