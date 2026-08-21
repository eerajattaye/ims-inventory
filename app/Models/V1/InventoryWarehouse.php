<?php

namespace App\Models\V1;

use App\Enums\V1\InventoryWarehouseType;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryWarehouse extends BaseModel
{
    protected $casts = [
        'address' => 'array',
        'contact_info' => 'array',
        'type' => InventoryWarehouseType::class,
        'is_active' => 'boolean',
    ];

    protected $appends = ['full_address'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(InventoryStock::class, 'warehouse_id');
    }

    public function outgoingTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'from_warehouse_id');
    }

    public function incomingTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'to_warehouse_id');
    }

    public function transfersAsSource(): HasMany
    {
        return $this->hasMany(InventoryTransfer::class, 'from_warehouse_id');
    }

    public function transfersAsDestination(): HasMany
    {
        return $this->hasMany(InventoryTransfer::class, 'to_warehouse_id');
    }

    public function defaultProcurementOrders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'default_warehouse_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, InventoryWarehouseType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeWithLocation($query, string $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    // Accessors
    public function getFullAddressAttribute(): string
    {
        if (!$this->address) {
            return '';
        }

        $parts = array_filter([
            $this->address['line1'] ?? null,
            $this->address['line2'] ?? null,
            $this->address['city'] ?? null,
            $this->address['state'] ?? null,
            $this->address['postal_code'] ?? null,
            $this->address['country'] ?? null,
        ]);

        return implode(', ', $parts);
    }

    // Business Logic
    public function canReceiveStock(): bool
    {
        return $this->is_active && !in_array($this->type, [
            InventoryWarehouseType::QUARANTINE,
            InventoryWarehouseType::REPAIR,
        ], true);
    }

    public function canShipStock(): bool
    {
        return $this->is_active && $this->type !== InventoryWarehouseType::QUARANTINE;
    }

    public function isQuarantine(): bool
    {
        return $this->type === InventoryWarehouseType::QUARANTINE;
    }
}
