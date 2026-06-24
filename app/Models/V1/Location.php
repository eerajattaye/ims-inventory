<?php

namespace App\Models\V1;

use App\Enums\V1\LocationType;
use App\Models\BaseModel;
use App\Models\User;
use App\Models\V2\Rack;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends BaseModel
{
    use HasAuditLog;

    protected $guarded = [];

    protected $appends = ['full_address'];

    protected function casts(): array {
           return [
            'metadata' => 'array',
            'contact_info' => 'array',
            'cooling_info' => 'array',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'type' => LocationType::class
        ];
    }
    public function parentLocation(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_location_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_location_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function warehouses(): HasMany
    {
        return $this->hasMany(InventoryWarehouse::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function defaultUsers(): HasMany
    {
        return $this->hasMany(User::class, 'default_location_id');
    }

    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(AssetTransfer::class, 'from_location_id');
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(AssetTransfer::class, 'to_location_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, LocationType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDataCenters($query)
    {
        return $query->where('type', LocationType::DATA_CENTER);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_location_id');
    }

    // Accessors
    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ])->filter()->implode(', ');
    }
}
