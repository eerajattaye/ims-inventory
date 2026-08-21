<?php

namespace App\Services\V2;

use App\Enums\V2\StockTakeItemStatus;
use App\Enums\V2\StockTakeStatus;
use App\Models\V1\InventoryStock;
use App\Models\V2\StockTake;
use App\Models\V2\StockTakeItem;
use App\Models\User;
use App\Services\V1\InventoryService;
use Illuminate\Support\Facades\DB;

class StockTakeService
{
    /**
     * Create a new stock take (full or cycle)
     */
    public static function createStockTake(array $data): StockTake
    {
        return DB::transaction(function () use ($data): StockTake {
            $stockTake = StockTake::create($data);

            // Generate items based on scope
            if ($stockTake->type === 'full' || $stockTake->type === 'cycle') {
                $query = InventoryStock::query();

                if ($stockTake->warehouse_id) {
                    $query->where('warehouse_id', $stockTake->warehouse_id);
                }
                if ($stockTake->asset_type_id) {
                    $query->where('asset_type_id', $stockTake->asset_type_id);
                }

                $stocks = $query->get();

                foreach ($stocks as $stock) {
                    StockTakeItem::create([
                        'stock_take_id' => $stockTake->id,
                        'inventory_stock_id' => $stock->id,
                        'asset_type_id' => $stock->asset_type_id,
                        'warehouse_id' => $stock->warehouse_id,
                        'expected_quantity' => $stock->quantity_on_hand,
                        'status' => StockTakeItemStatus::PENDING->value,
                    ]);
                }
            }

            return $stockTake;
        });
    }

    /**
     * Start a stock take (change status to in_progress)
     */
    public static function startStockTake(StockTake $stockTake): void
    {
        if (!$stockTake->isPlanned()) {
            throw new \Exception('Only planned stock takes can be started.');
        }
        $stockTake->status = StockTakeStatus::IN_PROGRESS->value;
        $stockTake->started_at = now();
        $stockTake->save();
    }

    /**
     * Record count for a stock take item
     */
    public static function recordCount(StockTakeItem $item, int $countedQuantity, User $counter, ?string $notes = null): void
    {
        if (!$item->stockTake->isInProgress()) {
            throw new \Exception('Counts can only be recorded while the stock take is in progress.');
        }
        if ($countedQuantity < 0) {
            throw new \InvalidArgumentException('Counted quantity cannot be negative.');
        }
        if ($item->status !== StockTakeItemStatus::PENDING->value) {
            throw new \Exception('This item has already been counted.');
        }

        $item->counted_quantity = $countedQuantity;
        $item->calculateVariance();
        $item->status = StockTakeItemStatus::COUNTED->value;
        $item->counted_by = $counter->id;
        $item->counted_at = now();
        $item->notes = $notes;
        $item->save();
    }

    /**
     * Approve a stock take item (variance must be within threshold or manually approved)
     */
    public static function approveItem(StockTakeItem $item, User $approver, ?string $notes = null): void
    {
        if (!$item->isCounted()) {
            throw new \Exception('Only counted items can be approved.');
        }

        $item->status = StockTakeItemStatus::APPROVED->value;
        $item->approved_by = $approver->id;
        $item->approved_at = now();
        $item->notes = $notes;
        $item->save();
    }

    /**
     * Adjust inventory stock based on approved count
     */
    public static function applyAdjustment(StockTakeItem $item, User $performer): void
    {
        if (!$item->isApproved()) {
            throw new \Exception('Only approved items can be adjusted.');
        }

        DB::transaction(function () use ($item, $performer): void {
            $lockedItem = StockTakeItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            if (!$lockedItem->isApproved()) {
                throw new \Exception('Only approved items can be adjusted.');
            }

            $stock = InventoryStock::where('warehouse_id', $lockedItem->warehouse_id)
                ->where('asset_type_id', $lockedItem->asset_type_id)
                ->lockForUpdate()
                ->firstOrCreate(
                    [
                        'warehouse_id' => $lockedItem->warehouse_id,
                        'asset_type_id' => $lockedItem->asset_type_id,
                    ],
                    ['quantity_on_hand' => 0, 'quantity_reserved' => 0, 'quantity_available' => 0]
                );

            $current = $stock->quantity_on_hand;
            $new = $lockedItem->counted_quantity;
            $difference = $new - $current;

            if ($difference != 0) {
                $transactionType = $difference > 0 ? 'adjustment_add' : 'adjustment_subtract';
                InventoryService::adjust($stock, $transactionType, abs($difference), [
                    'reason' => "Stock take adjustment: {$lockedItem->stockTake->name}",
                    'performed_by' => $performer->id,
                    'reference_number' => $lockedItem->stockTake->id,
                ]);
            }

            $lockedItem->status = StockTakeItemStatus::ADJUSTED->value;
            $lockedItem->save();
            $item->refresh();
        });
    }

    /**
     * Complete stock take (after all items adjusted)
     */
    public static function completeStockTake(StockTake $stockTake): void
    {
        $remaining = $stockTake->items()->where('status', '!=', StockTakeItemStatus::ADJUSTED->value)->count();
        if ($remaining > 0) {
            throw new \Exception("Cannot complete: {$remaining} items not yet adjusted.");
        }

        $stockTake->status = StockTakeStatus::COMPLETED->value;
        $stockTake->completed_at = now();
        $stockTake->save();

        // Notify admins
        // ...
    }

    /**
     * Bulk approve all items with variance below threshold
     */
    public static function autoApproveItems(StockTake $stockTake, int $varianceThreshold = 5): int
    {
        $items = $stockTake->items()
            ->where('status', StockTakeItemStatus::COUNTED->value)
            ->whereRaw('ABS(variance) <= ?', [$varianceThreshold])
            ->get();

        foreach ($items as $item) {
            self::approveItem($item, auth()->user(), 'Auto-approved (variance within threshold)');
        }

        return $items->count();
    }
}
