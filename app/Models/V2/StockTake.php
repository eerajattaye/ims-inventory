<?php

namespace App\Models\V2;

use App\Enums\V2\StockTakeStatus;
use App\Models\User;
use App\Models\V1\AssetType;
use App\Models\V1\InventoryWarehouse;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StockTake extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'scheduled_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function warehouse()
    {
        return $this->belongsTo(InventoryWarehouse::class);
    }

    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function items()
    {
        return $this->hasMany(StockTakeItem::class);
    }

    public function isPlanned(): bool
    {
        return $this->status === StockTakeStatus::PLANNED->value;
    }

    public function isInProgress(): bool
    {
        return $this->status === StockTakeStatus::IN_PROGRESS->value;
    }
}
