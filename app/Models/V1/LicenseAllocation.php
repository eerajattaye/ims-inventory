<?php

namespace App\Models\V1;

use App\Enums\V1\LicenseAllocationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseAllocation extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $appends = ['days_since_allocation', 'is_active', 'allocated_to_name'];

    protected $casts = [
        'allocated_at' => 'date',
        'revoked_at' => 'date',
        'status' => LicenseAllocationStatus::class
    ];

    protected static function booted(): void
    {
        // Optional: Enforce mutual exclusivity between asset and user
        static::saving(static function (self $allocation): void {
            if ($allocation->asset_id && $allocation->user_id) {
                throw new \InvalidArgumentException('License cannot be allocated to both an asset and a user.');
            }
        });
    }

    public function license(): BelongsTo
    {
        return $this->belongsTo(SoftwareLicense::class, 'license_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', LicenseAllocationStatus::ACTIVE);
    }

    public function scopeRevoked($query)
    {
        return $query->where('status', LicenseAllocationStatus::REVOKED);
    }

    public function scopeForUser($query, string $userId)
    {
        return $query->where('user_id', $userId)->whereNull('revoked_at');
    }

    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId)->whereNull('revoked_at');
    }

    // Accessors
    public function getIsActiveAttribute(): bool
    {
        return $this->status === LicenseAllocationStatus::ACTIVE && !$this->revoked_at;
    }

    public function getDaysSinceAllocationAttribute(): ?int
    {
        if (!$this->allocated_at) return null;
        return $this->allocated_at->diffInDays($this->revoked_at ?? now(), false);
    }

    public function getAllocatedToNameAttribute(): ?string
    {
        return $this->user?->name ?? $this->asset?->name ?? null;
    }

    // Business Logic
    public function revoke(?string $reason = null): void
    {
        if ($this->status !== LicenseAllocationStatus::ACTIVE) return;

        $this->update([
            'status' => LicenseAllocationStatus::REVOKED,
            'revoked_at' => now()->toDateString(),
            'notes' => $reason ? "{$this->notes}\n[Revoked]: {$reason}" : $this->notes,
        ]);
    }

}
