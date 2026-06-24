<?php

namespace App\Models\V2;

use App\Enums\V2\StockTakeItemStatus;
use App\Models\User;
use App\Models\V1\AssetType;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StockTakeItem extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'counted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function stockTake()
    {
        return $this->belongsTo(StockTake::class);
    }

    public function inventoryStock()
    {
        return $this->belongsTo(InventoryStock::class);
    }

    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(InventoryWarehouse::class);
    }

    public function countedBy()
    {
        return $this->belongsTo(User::class, 'counted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function calculateVariance(): ?int
    {
        if ($this->counted_quantity !== null) {
            $this->variance = $this->counted_quantity - $this->expected_quantity;
            return $this->variance;
        }
        return null;
    }

    public function isCounted(): bool
    {
        return $this->status === StockTakeItemStatus::COUNTED->value;
    }

    public function isApproved(): bool
    {
        return $this->status === StockTakeItemStatus::APPROVED->value;
    }
}
