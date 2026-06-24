<?php

namespace App\Models\V1;


use App\Models\BaseModel;
use App\Models\User;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Department extends BaseModel
{
    use HasAuditLog;

    protected $appends = ['full_path'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parentDepartment(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_department_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_department_id');
    }

    public function headUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'head_user_id');
    }

    public function assets(): HasManyThrough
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

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function requestedProcurementItems(): HasMany
    {
        return $this->hasMany(ProcurementItem::class, 'requested_for_department_id');
    }

    public function assignments(): MorphMany
    {
        return $this->morphMany(AssetAssignment::class, 'assignable');
    }


    // Accessor to get currently assigned assets
    public function getAssignedAssetsAttribute(): \Illuminate\Support\Collection
    {
        return $this->assignments()
            ->where('is_active', true)
            ->with('asset')
            ->get()
            ->pluck('asset')
            ->filter();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeHead($query)
    {
        return $query->whereNull('parent_department_id');
    }

    // Accessors
    public function getFullPathAttribute(): string
    {
        if ($this->parentDepartment) {
            return $this->parentDepartment->full_path . ' > ' . $this->name;
        }
        return $this->name;
    }


}
