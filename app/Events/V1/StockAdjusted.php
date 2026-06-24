<?php

namespace App\Events\V1;

use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockAdjusted
{
    use Dispatchable, SerializesModels;
    public function __construct(public InventoryStock $stock, public InventoryTransaction $transaction) {}
}
