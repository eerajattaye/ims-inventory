<?php

namespace App\Models\V1;

use App\Enums\V1\SoftwareLicenseStatus;
use App\Enums\V1\SoftwareLicenseType;
use App\Models\BaseModel;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftwareLicense extends BaseModel
{
    use HasAuditLog;

    protected $appends = ['available_seats', 'days_until_expiry', 'is_expiring_soon'];

    protected function casts(): array
    {
        return [
            'terms' => 'array',
            'metadata' => 'array',
            'purchase_date' => 'date',
            'start_date' => 'date',
            'expiry_date' => 'date',
            'type' => SoftwareLicenseType::class,
            'status' => SoftwareLicenseStatus::class,
            'auto_renew' => 'boolean',
            'termination_notice_days' => 'integer',
            'total_seats' => 'integer',
            'used_seats' => 'integer',
            'cost_per_seat' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(LicenseAllocation::class, 'license_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', SoftwareLicenseStatus::ACTIVE);
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    public function scopeAutoRenewEnabled($query)
    {
        return $query->where('auto_renew', true);
    }

    public function scopeOverAllocated($query)
    {
        return $query->whereColumn('used_seats', '>', 'total_seats');
    }

    protected function availableSeats(): Attribute
    {
        return Attribute::make(
            get: fn(): int => max(0, $this->total_seats - $this->used_seats)
        );
    }


    // Accessors
    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expiry_date)
            return null;
        return now()->diffInDays($this->expiry_date, false);
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiry_date
            && $this->expiry_date->diffInDays(now(), false) <= 30
            && $this->status === SoftwareLicenseStatus::ACTIVE;
    }

    // Business Logic
    public function isExpired(): bool
    {
        return $this->expiry_date && now()->gt($this->expiry_date);
    }

    public function allocateSeat(): bool
    {
        if ($this->used_seats >= $this->total_seats) {
            return false;
        }

        $this->increment('used_seats');
        $this->updateStatusBasedOnDates();
        return true;
    }

    public function releaseSeat(): void
    {
        if ($this->used_seats > 0) {
            $this->decrement('used_seats');
        }
    }

    public function updateStatusBasedOnDates(): void
    {
        if ($this->isExpired() && $this->status !== SoftwareLicenseStatus::EXPIRED) {
            $this->status = SoftwareLicenseStatus::EXPIRED;
            $this->saveQuietly();
        }
    }
}
