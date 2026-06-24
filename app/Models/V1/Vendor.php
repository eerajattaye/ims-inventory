<?php

namespace App\Models\V1;

use App\Enums\V1\VendorTier;
use App\Models\BaseModel;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends BaseModel
{
    use HasAuditLog;

    protected $guarded = [];
    protected $appends = ['contract_status', 'days_until_contract_end'];
    protected $casts = [
        'address' => 'array',
        'contact_info' => 'array',
        'contract_details' => 'array',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'vendor_tier' => VendorTier::class,
        'contract_value' => 'decimal:2',
        'performance_rating' => 'integer',
        'is_active' => 'boolean',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function procurementOrders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class);
    }

    public function softwareLicenses(): HasMany
    {
        return $this->hasMany(SoftwareLicense::class);
    }

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTier($query, VendorTier $tier)
    {
        return $query->where('vendor_tier', $tier);
    }

    public function scopeWithActiveContracts($query)
    {
        return $query->where('contract_end_date', '>=', now())
            ->orWhereNull('contract_end_date');
    }

    public function scopeHighPerforming($query, int $minRating = 80)
    {
        return $query->where('performance_rating', '>=', $minRating);
    }

    // Accessors
    public function getContractStatusAttribute(): string
    {
        if (!$this->contract_end_date) return 'no_contract';
        if ($this->contract_end_date->isPast()) return 'expired';
        if ($this->contract_end_date->diffInDays(now(), false) <= 90) return 'expiring_soon';
        return 'active';
    }

    public function getDaysUntilContractEndAttribute(): ?int
    {
        if (!$this->contract_end_date) return null;
        return now()->diffInDays($this->contract_end_date, false);
    }

    // Business Logic
    public function isActiveContract(): bool
    {
        return $this->contract_end_date === null || $this->contract_end_date->isFuture();
    }

    public function isExpiringSoon(int $days = 90): bool
    {
        return $this->contract_end_date
            && $this->contract_end_date->diffInDays(now(), false) <= $days;
    }

    public function getTotalSpendAttribute(): float
    {
        return $this->procurementOrders()->sum('total_cost');
    }
}
