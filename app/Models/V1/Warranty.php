<?php

namespace App\Models\V1;

use App\Enums\V1\WarrantyStatus;
use App\Enums\V1\WarrantyType;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warranty extends Model
{
    use HasUuids, HasAuditLog;

    protected $guarded = [];

    protected $appends = ['days_remaining', 'is_expiring_soon', 'coverage_summary'];

    protected function casts(): array
    {
        return [
            'terms' => 'array',
            'covered_components' => 'array',
            'exclusions' => 'array',
            'claim_history' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'type' => WarrantyType::class,
            'status' => WarrantyStatus::class,
            'duration_months' => 'integer',
            'cost' => 'decimal:2',
            'auto_renew' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Auto-expire warranty if end_date is in the past
        static::saving(static function (self $warranty): void {
            if (
                $warranty->end_date
                && $warranty->end_date->isPast()
                && $warranty->status === WarrantyStatus::ACTIVE
            ) {
                $warranty->status = WarrantyStatus::EXPIRED;
            }
        });
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', WarrantyStatus::ACTIVE)
            ->where('end_date', '>=', now());
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', WarrantyStatus::ACTIVE)
            ->whereBetween('end_date', [now(), now()->addDays($days)]);
    }

    public function scopeExpired($query)
    {
        return $query->where('status', WarrantyStatus::EXPIRED)
            ->orWhere('end_date', '<', now());
    }

    public function scopeAutoRenewEnabled($query)
    {
        return $query->where('auto_renew', true);
    }

    // Accessors
    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->end_date)
            return null;
        return now()->diffInDays($this->end_date, false);
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->end_date
            && $this->end_date->diffInDays(now(), false) <= 30
            && $this->status === WarrantyStatus::ACTIVE;
    }

    public function getCoverageSummaryAttribute(): string
    {
        $parts = array_filter([
            $this->coverage_level ?? null,
            $this->type?->value ?? $this->type,
        ]);
        return implode(' - ', $parts) ?: 'Standard';
    }

    // Business Logic
    public function isExpired(): bool
    {
        return $this->end_date && now()->gt($this->end_date);
    }

    public function canBeClaimed(): bool
    {
        return $this->status === WarrantyStatus::ACTIVE
            && !$this->isExpired();
    }

    public function checkAndUpdateStatus(): void
    {
        if ($this->isExpired() && $this->status === WarrantyStatus::ACTIVE) {
            $this->status = WarrantyStatus::EXPIRED;
            $this->saveQuietly(); // Prevent audit log spam
        }
    }

    public function markAsClaimed(?string $claimNotes = null): void
    {
        if (!$this->canBeClaimed())
            return;

        $history = $this->claim_history ?? [];
        $history[] = [
            'claimed_at' => now()->toISOString(),
            'notes' => $claimNotes,
        ];

        $this->status = WarrantyStatus::CLAIMED;
        $this->claim_history = $history;
        $this->saveQuietly();
    }
}
