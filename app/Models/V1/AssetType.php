<?php

namespace App\Models\V1;

use App\Models\BaseModel;
use App\Models\V1\InventoryStock;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetType extends BaseModel
{
    use HasAuditLog;

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'default_attributes' => 'array',
            'component_schema' => 'array',
            'accessory_schema' => 'array',
            'network_schema' => 'array',
            'power_requirements' => 'array',
            'environmental_requirements' => 'array',
            // Numeric & Boolean
            'is_active' => 'boolean',
            'default_purchase_cost' => 'decimal:2',
            'default_salvage_value' => 'decimal:2',
            'default_warranty_months' => 'integer',
            'default_lifecycle_months' => 'integer',
            'default_maintenance_interval_days' => 'integer',
        ];
    }

    protected $appends = ['full_identifier'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function inventoryStocks(): HasMany
    {
        return $this->hasMany(InventoryStock::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(AssetComponent::class, 'component_type_id');
    }

    public function procurementItems(): HasMany
    {
        return $this->hasMany(ProcurementItem::class, 'asset_type_id');
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'asset_type_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSerialized($query)
    {
        return $query->whereHas('category', fn($q) => $q->where('tracking_type', 'serialized'));
    }

    public function scopeConsumable($query)
    {
        return $query->whereHas('category', fn($q) => $q->where('tracking_type', 'consumable'));
    }

    // Accessors
    public function getFullIdentifierAttribute(): string
    {
        return "{$this->manufacturer} {$this->model} ({$this->code})";
    }

}
