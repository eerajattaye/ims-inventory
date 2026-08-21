<?php

namespace App\Models\V1;

use App\Traits\HasAuditLog;
use Exception;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryStock extends Model
{
    use HasUuids, HasAuditLog;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'quantity_on_hand' => 'integer',
            'quantity_reserved' => 'integer',
            'quantity_available' => 'integer',
            'minimum_quantity' => 'integer',
            'maximum_quantity' => 'integer',
            'reorder_point' => 'integer',
            'reorder_quantity' => 'integer',
            'max_stock_level' => 'integer',
            'unit_cost' => 'decimal:2',
            'reservation_expires_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    protected $appends = ['stock_health_percentage', 'is_overstocked'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class);
    }

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'asset_type_id', 'asset_type_id')
            ->where('warehouse_id', $this->warehouse_id);
    }

    // Scopes
    public function scopeForWarehouse($query, string $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeForAssetType($query, string $assetTypeId)
    {
        return $query->where('asset_type_id', $assetTypeId);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity_available', '<=', 'reorder_point');
    }

    public function scopeExpiredReservations($query)
    {
        return $query->whereNotNull('reservation_expires_at')
            ->where('reservation_expires_at', '<=', now());
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function reserve(int $quantity, ?int $expiresInHours = null): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Reservation quantity must be positive.');
        }

        DB::transaction(function () use ($quantity, $expiresInHours): void {
            $stock = self::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if ($stock->quantity_available < $quantity) {
                throw new \RuntimeException("Insufficient available stock. Required: {$quantity}, Available: {$stock->quantity_available}");
            }

            $stock->quantity_reserved += $quantity;
            $stock->quantity_available -= $quantity;
            if ($expiresInHours !== null) {
                $stock->reservation_expires_at = now()->addHours($expiresInHours);
            }
            $stock->saveQuietly();

            // Refresh local instance
            $this->refresh();
        });
    }

    /**
     * @throws Throwable
     */
    public function releaseReservation(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Release quantity must be positive.');
        }

        DB::transaction(function () use ($quantity): void {
            $stock = self::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if ($stock->quantity_reserved < $quantity) {
                throw new \RuntimeException("Insufficient reserved stock to release. Requested: {$quantity}, Reserved: {$stock->quantity_reserved}");
            }

            $stock->quantity_reserved -= $quantity;
            $stock->quantity_available += $quantity;
            $stock->saveQuietly();

            $this->refresh();
        });
    }

    public function isBelowReorderPoint(): bool
    {
        return $this->quantity_available <= $this->reorder_point;
    }

    public function isLowStock(): bool
    {
        return
            $this->quantity_available <= $this->reorder_point;
    }

    // Accessors
    public function getStockHealthPercentageAttribute(): float
    {
        if ($this->max_stock_level == 0) {
            return 0.0;
        }
        return round(($this->quantity_on_hand / $this->max_stock_level) * 100, 2);
    }

    public function getIsOverstockedAttribute(): bool
    {
        return $this->max_stock_level !== null && $this->quantity_on_hand > $this->max_stock_level;
    }
}
