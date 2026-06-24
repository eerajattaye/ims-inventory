<?php

namespace App\Events\V1;

use App\Models\V1\InventoryStock;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReorderPointReached
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public InventoryStock $stock){}

    public function toAlert(): array
    {
        return [
            'asset_type_id' => $this->stock->asset_type_id,
            'alert_type' => 'low_stock',
            'severity' => 'high',
            'title' => 'Low Stock Alert',
            'message' => "Stock for {$this->stock->assetType->name} is below reorder point.",
        ];
    }
}
