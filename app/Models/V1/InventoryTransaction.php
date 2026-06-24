<?php

namespace App\Models\V1;

use App\Enums\V2\InventoryTransactionType;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryTransaction extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $casts = [
        'transaction_data' => 'array',
        'transaction_at' => 'datetime',
        'transaction_type' => InventoryTransactionType::class,
        'quantity' => 'integer',
        'quantity_before' => 'integer',
        'quantity_after' => 'integer',
    ];

    protected $appends = ['net_quantity_change', 'is_stock_decreasing'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class);
    }

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class, 'to_warehouse_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function procurementOrder(): BelongsTo
    {
        return $this->belongsTo(ProcurementOrder::class, 'procurement_order_id');
    }

    public function performedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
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

    public function scopeOfType($query, InventoryTransactionType $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('transaction_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getNetQuantityChangeAttribute(): int
    {
        return $this->quantity_after - $this->quantity_before;
    }

    public function getIsStockDecreasingAttribute(): bool
    {
        return $this->net_quantity_change < 0;
    }

    /**
     * @throws Throwable
     */
    // Business Logic: Apply transaction with proper reservation handling
    public static function apply(InventoryStock $stock, array $data): self
    {
        return DB::transaction(static function () use ($stock, $data) {
            $beforeOnHand = $stock->quantity_on_hand;
            $beforeReserved = $stock->quantity_reserved;

            $quantity = $data['quantity'];
            $type = $data['transaction_type'];

            // Handle quantity_on_hand changes
            $newOnHand = match ($type) {
                'receive', 'adjustment_add', 'return' => $beforeOnHand + $quantity,
                'issue', 'adjustment_subtract', 'write_off' => $beforeOnHand - $quantity,
                default => $beforeOnHand,
            };

            // Handle quantity_reserved changes
            $newReserved = match ($type) {
                'reservation' => $beforeReserved + $quantity,
                'reservation_release' => $beforeReserved - $quantity,
                default => $beforeReserved,
            };

            // Validate
            if ($newOnHand < 0) {
                throw new \RuntimeException("Insufficient stock on hand. Required: {$quantity}, Available: {$beforeOnHand}");
            }
            if ($newReserved < 0) {
                throw new \RuntimeException("Insufficient reserved stock. Requested: {$quantity}, Reserved: {$beforeReserved}");
            }
            if ($type === 'reservation' && $stock->quantity_available < $quantity) {
                throw new \RuntimeException("Insufficient available stock for reservation.");
            }

            $newAvailable = $newOnHand - $newReserved;

            // Lock and update stock
            $lockedStock = InventoryStock::whereKey($stock->id)->lockForUpdate()->firstOrFail();
            $lockedStock->quantity_on_hand = $newOnHand;
            $lockedStock->quantity_reserved = $newReserved;
            $lockedStock->quantity_available = $newAvailable;
            $lockedStock->saveQuietly();

            return self::create(array_merge($data, [
                'quantity_before' => $beforeOnHand,
                'quantity_after' => $newOnHand,
                'warehouse_id' => $lockedStock->warehouse_id,
                'asset_type_id' => $lockedStock->asset_type_id,
                'transaction_at' => now(),
            ]));
        });
    }
}
