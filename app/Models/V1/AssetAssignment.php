<?php

namespace App\Models\V1;

use App\Enums\V1\AssignmentType;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AssetAssignment extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'assignment_conditions' => 'array',
        'assigned_at' => 'datetime',
        'returned_at' => 'datetime',
        'assignment_type' => AssignmentType::class,
        'is_active' => 'boolean',
    ];

    protected $appends = ['duration_days', 'assignable_name'];

    /**
     * Attributes to include in the Audit.
     *
     * @var array
     */
    protected array $auditInclude = [

    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function assignable(): MorphTo
    {
        return $this->morphTo();
    }

    public function assignedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeForAsset($query, Asset $asset)
    {
        return $query->where('asset_id', $asset->id);
    }

    public function scopeForAssignable($query, Model $assignable)
    {
        return $query->where('assignable_type', $assignable->getMorphClass())
            ->where('assignable_id', $assignable->id);
    }

    public function scopeNotReturned($query)
    {
        return $query->where('is_active', true)
            ->whereNull('returned_at');
    }

    public function getDurationDaysAttribute(): ?int
    {
        if (!$this->assigned_at) return null;

        $end = $this->returned_at ?? now();
        return $this->assigned_at->diffInDays($end, false);
    }

    public function getAssignableNameAttribute(): ?string
    {
        return $this->assignable?->name ?? $this->assignable?->email ?? null;
    }

    // Business logic helpers
    public function isCurrentlyAssigned(): bool
    {
        return $this->is_active && !$this->returned_at;
    }

    public function returnAsset(?User $returnedBy = null, ?string $notes = null): bool
    {
        if (!$this->is_active) return false;

        $this->update([
            'is_active' => false,
            'returned_at' => now(),
            'notes' => $notes ? "{$this->notes}\n[Returned]: {$notes}" : $this->notes,
        ]);

        // Optional: Log the return event
        // activity()->causedBy($returnedBy)->performedOn($this->asset)->log('assignment_returned');

        return true;
    }

}
