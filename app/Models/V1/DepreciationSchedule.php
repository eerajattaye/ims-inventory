<?php

namespace App\Models\V1;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepreciationSchedule extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'yearly_schedule' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'purchase_cost' => 'decimal:2',
        'salvage_value' => 'decimal:2',
        'useful_life_months' => 'integer',
        'monthly_depreciation' => 'decimal:2',
        'accumulated_depreciation' => 'decimal:2',
        'current_book_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected $appends = ['remaining_value_percentage', 'is_fully_depreciated'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFullyDepreciated($query)
    {
        return $query->whereColumn('accumulated_depreciation', '>=', DB::raw('purchase_cost - salvage_value'));
    }

    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId);
    }

    // Accessors
    public function getIsFullyDepreciatedAttribute(): bool
    {
        return $this->accumulated_depreciation >= ($this->purchase_cost - $this->salvage_value);
    }

    public function getRemainingValuePercentageAttribute(): float
    {
        $cost = (float)($this->purchase_cost ?? 0);

        if ($cost <= 0) {
            return 0.0;
        }

        $bookValue = (float)($this->current_book_value ?? 0);
        return round(($bookValue / $cost) * 100, 2);
    }

    public function getRemainingMonthsAttribute(): ?int
    {
        if (!$this->start_date || !$this->end_date) {
            return null;
        }
        return now()->diffInMonths($this->end_date, false);
    }


    public function applyMonthlyDepreciation(): void
    {
        if (!$this->is_active) {
            return;
        }

        $maxDepreciation = $this->purchase_cost - $this->salvage_value;

        if ($this->accumulated_depreciation < $maxDepreciation) {
            $this->accumulated_depreciation += $this->monthly_depreciation;
            $this->accumulated_depreciation = min($this->accumulated_depreciation, $maxDepreciation);
        }

        $this->current_book_value = max($this->purchase_cost - $this->accumulated_depreciation, $this->salvage_value);

        // Quiet save prevents audit log spam during cron/scheduled batches
        $this->saveQuietly();
    }
}
