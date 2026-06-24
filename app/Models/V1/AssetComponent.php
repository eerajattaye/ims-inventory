<?php

namespace App\Models\V1;

use App\Enums\V1\AssetComponentStatus;
use App\Models\BaseModel;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class AssetComponent extends BaseModel
{
    use HasAuditLog;

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'metadata' => 'array',
            'install_date' => 'date',
            'warranty_end_date' => 'date',
            'status' => AssetComponentStatus::class,
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function componentType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class, 'component_type_id');
    }

    public function redundantComponent(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'redundant_component_id');
    }

    // Scopes
    public function scopeOperational($query)
    {
        return $query->where('status', AssetComponentStatus::OPERATIONAL);
    }

    public function scopeFailedOrDegraded($query)
    {
        return $query->whereIn('status', [
            AssetComponentStatus::FAILED,
            AssetComponentStatus::DEGRADED,
        ]);
    }

    // Accessors
    public function getFullIdentifierAttribute(): string
    {
        $parts = array_filter([
            $this->manufacturer,
            $this->model,
            $this->serial_number ? "({$this->serial_number})" : null,
            $this->slot_position ? "[Slot {$this->slot_position}]" : null,
        ]);
        return implode(' ', $parts) ?: $this->name;
    }

    public function getIsUnderWarrantyAttribute(): bool
    {
        return $this->warranty_end_date && $this->warranty_end_date->isFuture();
    }

    // Business Logic
    public function canBeRemoved(): bool
    {
        return !in_array($this->status, [
            AssetComponentStatus::OPERATIONAL,
            AssetComponentStatus::DEGRADED,
        ], true);
    }
}
