<?php

namespace App\Models\V1;


use App\Enums\V1\AssetAccessoryStatus;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetAccessory extends BaseModel
{
    protected $casts = [
        'specifications' => 'array',
        'metadata' => 'array',
        'status' => AssetAccessoryStatus::class
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    // Scopes
    public function scopeAttached($query)
    {
        return $query->where('status', AssetAccessoryStatus::ATTACHED);
    }

    public function scopeLostOrDamaged($query)
    {
        return $query->whereIn('status', [
            AssetAccessoryStatus::LOST,
            AssetAccessoryStatus::DAMAGED,
        ]);
    }

    // Accessors
    public function getFullIdentifierAttribute(): string
    {
        $parts = array_filter([
            $this->manufacturer,
            $this->model,
            $this->serial_number ? "({$this->serial_number})" : null,
        ]);
        return implode(' ', $parts) ?: $this->name;
    }

    public function getIsTrackableAttribute(): bool
    {
        return !empty($this->serial_number) || !empty($this->part_number);
    }

    // Business Logic
    public function hasAvailableQuantity(int $requested): bool
    {
        return $this->status === AssetAccessoryStatus::ATTACHED
            && $this->quantity >= $requested;
    }
}
