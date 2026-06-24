<?php

namespace App\Models\V1;

use App\Enums\V1\ProcurementItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProcurementItem extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $appends = ['remaining_quantity', 'received_percentage', 'is_fully_received'];
    protected $casts = [
        'specifications' => 'array',
        'quantity_ordered' => 'integer',
        'quantity_received' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'status' => ProcurementItemStatus::class,
    ];

    public function procurementOrder(): BelongsTo
    {
        return $this->belongsTo(ProcurementOrder::class);
    }

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function requestedForDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'requested_for_department_id');
    }

    public function requestedForLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'requested_for_location_id');
    }

// Scopes
    public function scopePending($query)
    {
        return $query->where('status', ProcurementItemStatus::PENDING);
    }

    public function scopeReceived($query)
    {
        return $query->where('status', ProcurementItemStatus::RECEIVED);
    }

    public function scopeForOrder($query, string $orderId)
    {
        return $query->where('procurement_order_id', $orderId);
    }

    // Accessors
    public function getRemainingQuantityAttribute(): int
    {
        return max(0, $this->quantity_ordered - $this->quantity_received);
    }

    public function getReceivedPercentageAttribute(): float
    {
        if ($this->quantity_ordered == 0) return 0.0;
        return round(($this->quantity_received / $this->quantity_ordered) * 100, 2);
    }

    public function getIsFullyReceivedAttribute(): bool
    {
        return $this->quantity_received >= $this->quantity_ordered;
    }

    // Business Logic
    /**
     * @throws Throwable
     */
    public function receive(int $quantity): void
    {
        DB::transaction( function () use ($quantity): void {
            $item = self::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if ($quantity <= 0) {
                throw new \InvalidArgumentException('Quantity must be positive');
            }

            $remaining = $item->quantity_ordered - $item->quantity_received;
            if ($quantity > $remaining) {
                throw new \RuntimeException("Cannot receive {$quantity}. Only {$remaining} remaining.");
            }

            $item->quantity_received += $quantity;
            $item->status = $item->is_fully_received
                ? ProcurementItemStatus::RECEIVED
                : ProcurementItemStatus::PARTIALLY_RECEIVED;

            $item->saveQuietly();
            $this->refresh();
        });
    }
}
