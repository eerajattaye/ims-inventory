<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\V1\UserType;
use App\Models\V1\Alert;
use App\Models\V1\Asset;
use App\Models\V1\AssetAssignment;
use App\Models\V1\AssetLifecycleEvent;
use App\Models\V1\Department;
use App\Models\V1\InventoryTransaction;
use App\Models\V1\LicenseAllocation;
use App\Models\V1\Location;
use App\Models\V1\MaintenanceRecord;
use App\Models\V1\ProcurementOrder;
use App\Models\V1\WorkOrder;
use App\Traits\HasAuditLog;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\LogOptions;

//use Spatie\Activitylog\Traits\LogsActivity;

#[Fillable([
    'name',
    'email',
    'password',
    'type',
    'timezone',
    'preferences',
    'default_location_id',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids, SoftDeletes, HasAuditLog;

//    use LogsActivity;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferences' => 'array',
            'type' => UserType::class,
            'is_active' => 'boolean',
        ];
    }

//    public function getActivitylogOptions(): LogOptions
//    {
//        return LogOptions::defaults()->logAll();
//    }

    public function defaultLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'default_location_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && in_array($this->type, UserType::cases(), true);
    }

    public function isAdmin(): bool
    {
        return $this->type === UserType::ADMIN;
    }

    public function isManager(): bool
    {
        return $this->type === UserType::MANAGER;
    }

    public function isTechnician(): bool
    {
        return $this->type === UserType::TECHNICIAN;
    }

    public function assignedAssets(): HasManyThrough
    {
        return $this->hasManyThrough(
            Asset::class,
            AssetAssignment::class,
            'assignable_id',
            'id',
            'id',
            'asset_id'
        )->where('asset_assignments.assignable_type', self::class)
            ->where('asset_assignments.is_active', true);
    }

    public function assetAssignmentsMade(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'assigned_by');
    }

    public function lastAuditedAssets(): HasMany
    {
        return $this->hasMany(Asset::class, 'last_audit_by');
    }

    public function requestedWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'requested_by');
    }

    public function assignedWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'assigned_to');
    }

    public function approvedWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'approved_by');
    }

    public function requestedProcurementOrders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'requested_by');
    }

    public function approvedProcurementOrders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'approved_by');
    }

    public function performedInventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'performed_by');
    }

    public function performedLifecycleEvents(): HasMany
    {
        return $this->hasMany(AssetLifecycleEvent::class, 'performed_by');
    }

    public function performedMaintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'performed_by');
    }

    public function licenseAllocations(): HasMany
    {
        return $this->hasMany(LicenseAllocation::class);
    }

    public function acknowledgedAlerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'acknowledged_by');
    }

    public function resolvedAlerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'resolved_by');
    }

    public function headedDepartment(): HasOne
    {
        return $this->hasOne(Department::class, 'head_user_id');
    }

    public function setPasswordAttribute($value): void
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
}
