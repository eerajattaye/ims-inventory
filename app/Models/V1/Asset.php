<?php

namespace App\Models\V1;

use Exception;
use App\Models\Tag;
use App\Models\User;
use App\Models\BaseModel;
use App\Traits\HasAuditLog;
use App\Enums\V1\AssetStatus;
use App\Enums\V1\LifecyclePhase;
use App\Enums\V1\WorkOrderStatus;
use Spatie\MediaLibrary\HasMedia;
use App\Models\V2\DisposalRequest;
use App\Traits\HasLifecycleEvents;
use App\Traits\HasMaintenanceSchedule;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Asset extends BaseModel implements HasMedia
{
    use HasLifecycleEvents, HasMaintenanceSchedule, HasAuditLog, InteractsWithMedia;

    protected $casts = [
        'position_details' => 'array',
        'network_configuration' => 'array',
        'firmware_info' => 'array',
        'custom_attributes' => 'array',
        'metadata' => 'array',
        'purchase_date' => 'date',
        'deployment_date' => 'date',
        'end_of_life_date' => 'date',
        'end_of_support_date' => 'date',
        'lease_end_date' => 'date',
        'last_audit_date' => 'date',
        'next_audit_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'status' => AssetStatus::class,
        'lifecycle_phase' => LifecyclePhase::class,
    ];

    protected static function booted(): void
    {
        static::deleting(static function (Asset $asset) {
            // Only check if it's a force delete (hard delete)
            if (!$asset->isForceDeleting()) {
                return true; // Allow soft delete
            }

            // Block hard delete if critical relations exist
            $blockingRelations = [
                'active assignments' => $asset->assignments()->where('is_active', true)->exists(),
                'in-progress work orders' => $asset->workOrders()
                    ->whereIn('status', [
                        WorkOrderStatus::SUBMITTED,
                        WorkOrderStatus::APPROVED,
                        WorkOrderStatus::IN_PROGRESS,
                        WorkOrderStatus::ON_HOLD,
                    ])
                    ->exists(),
                'active warranties' => $asset->warranties()->where('status', 'active')->exists(),
            ];

            $blocking = array_filter($blockingRelations);

            if (!empty($blocking)) {
                throw new Exception(
                    'Cannot permanently delete asset. Blocking relations: ' .
                    implode(', ', array_keys($blocking))
                );
            }
        });
    }

    // Relationships

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    // Get the currently assigned user (through the polymorphic pivot)
//    public function getCurrentAssigneeUserAttribute(): ?User
//    {
//        return $this->activeAssignment?->assignable_type === User::class
//            ? $this->activeAssignment?->assignable
//            : null;
//    }
//
//// Get the currently assigned department
//    public function getCurrentAssigneeDepartmentAttribute(): ?Department
//    {
//        return $this->activeAssignment?->assignable_type === Department::class;
//    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function parentAsset(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_asset_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_asset_id');
    }

    public function depreciationSchedule(): HasOne
    {
        return $this->hasOne(DepreciationSchedule::class);
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(AssetMetric::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(AssetComponent::class);
    }

    public function accessories(): HasMany
    {
        return $this->hasMany(AssetAccessory::class);
    }

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class);
    }

    public function activeWarranty(): HasOne
    {
        return $this->hasOne(Warranty::class)->where('status', 'active');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function lifecycleEvents(): HasMany
    {
        return $this->hasMany(AssetLifecycleEvent::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'asset_id');
    }

    // Procurement & Financial
    public function procurementOrder(): BelongsTo
    {
        return $this->belongsTo(ProcurementOrder::class);
    }

    public function disposalRequests(): HasMany
    {
        return $this->hasMany(DisposalRequest::class);
    }

    // Inventory & Licensing
    public function licenseAllocations(): HasMany
    {
        return $this->hasMany(LicenseAllocation::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(AssetAssignment::class)->where('is_active', true)->with('assignable');
    }

    public function dependencies(): HasMany
    {
        return $this->hasMany(AssetDependency::class, 'asset_id');
    }

    public function dependentAssets(): HasMany
    {
        return $this->hasMany(AssetDependency::class, 'depends_on_asset_id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(AssetTransfer::class, 'asset_id');
    }

    // Business Logic Methods

    //    public function activeAssignment()
//    {
//        return $this->assignments()->where('is_active', true)->first();
//    }

    public function getCurrentValueAttribute($value)
    {
        // If database has a value, use it (but ensure it's not > purchase_cost)
        if ($value !== null) {
            $purchaseCost = $this->purchase_cost ?? 0;
            return min($value, $purchaseCost);
        }

        // Fallback calculation using depreciation schedule
        $schedule = $this->depreciationSchedule;
        if ($schedule) {
            $monthsSinceStart = max(0, now()->diffInMonths($schedule->start_date)); // prevent negative
            $depreciated = $schedule->monthly_depreciation * $monthsSinceStart;
            $maxDepreciation = $schedule->purchase_cost - $schedule->salvage_value;
            $bookValue = $schedule->purchase_cost - min($depreciated, $maxDepreciation);
            return max($bookValue, $schedule->salvage_value);
        }

        return $this->purchase_cost ?? 0;
    }
    // Scopes for efficient filtering
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    public function scopeDeployed($query)
    {
        return $query->whereIn('status', [AssetStatus::DEPLOYED, AssetStatus::IN_USE]);
    }

    public function scopeExpiringWarranties($query, $days = 30)
    {
        return $query->whereHas('warranties', function ($q) use ($days): void {
            $q->where('status', 'active')
                ->whereBetween('end_date', [now(), now()->addDays($days)]);
        });
    }

    public function scopeDueForMaintenance($query)
    {
        return $query->whereNotNull('next_maintenance_date')
            ->where('next_maintenance_date', '<=', now())
            ->where('status', '!=', AssetStatus::UNDER_MAINTENANCE);
    }

    public function scopeWithCriticalAlerts($query)
    {
        return $query->whereHas('alerts', function ($q): void {
            $q->where('severity', 'critical')
                ->where('status', 'active');
        });
    }

    public function getCurrentAssigneeAttribute(): string|null
    {
        if (!$this->activeAssignment)
            return null;

        $assignable = $this->activeAssignment->assignable;
        return $assignable instanceof User
            ? $assignable->name
            : $assignable?->name;
    }

    public function getIsUnderWarrantyAttribute(): bool
    {
        return $this->activeWarranty !== null;
    }

    public function getDaysUntilMaintenanceAttribute(): int|null
    {
        if (!$this->next_maintenance_date)
            return null;
        return now()->diffInDays($this->next_maintenance_date, false);
    }
}
