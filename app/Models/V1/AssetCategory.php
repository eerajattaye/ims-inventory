<?php

namespace App\Models\V1;


use App\Models\BaseModel;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetCategory extends BaseModel
{
    use HasAuditLog;

    protected function casts(): array
    {
        return [
            'default_attributes' => 'array',
            'required_fields' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_category_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_category_id');
    }

    public function assetTypes(): HasMany
    {
        return $this->hasMany(AssetType::class, 'category_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSerialized($query)
    {
        return $query->where('tracking_type', 'serialized');
    }

    public function scopeConsumable($query)
    {
        return $query->where('tracking_type', 'consumable');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_category_id');
    }

    // Accessors
    public function getFullPathAttribute(): string
    {
        if ($this->parentCategory) {
            return $this->parentCategory->full_path . ' > ' . $this->name;
        }
        return $this->name;
    }

    public function getDepthLevelAttribute(): int
    {
        $depth = 0;
        $current = $this;
        while ($current->parentCategory) {
            $depth++;
            $current = $current->parentCategory;
        }
        return $depth;
    }


    // Business Logic
    public function allowsSerialized(): bool
    {
        return $this->tracking_type === 'serialized' || $this->tracking_type === null;
    }

    public function getAllDescendants(): \Illuminate\Support\Collection
    {
        $descendants = collect();
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        return $descendants;
    }

}
