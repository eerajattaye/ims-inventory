<?php

namespace App\Services\V1;

use App\Events\V1\ReorderPointReached;
use App\Events\V1\StockAdjusted;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use Exception;

class InventoryService
{
    /**
     * @throws Exception
     */
    public static function adjust(InventoryStock $stock, string $type, int $quantity, array $meta = []): InventoryTransaction
    {
        $before = $stock->quantity_on_hand;
        $newQty = match ($type) {
            'receive', 'adjustment_add', 'return' => $before + $quantity,
            'issue', 'adjustment_subtract', 'write_off', 'reservation' => $before - $quantity,
            default => $before,
        };

        if ($newQty < 0) throw new Exception("Insufficient stock for {$stock->assetType->name}");

        $stock->quantity_on_hand = $newQty;
        $stock->quantity_available = $stock->quantity_on_hand - $stock->quantity_reserved;
        $stock->save();

        $transaction = InventoryTransaction::create(array_merge($meta, [
            'warehouse_id' => $stock->warehouse_id,
            'asset_type_id' => $stock->asset_type_id,
            'transaction_type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $before,
            'quantity_after' => $newQty,
            'transaction_at' => now(),
        ]));

        event(new StockAdjusted($stock, $transaction));

        if ($stock->isBelowReorderPoint()) {
            event(new ReorderPointReached($stock));
        }

        return $transaction;
    }

    /**
     * @throws Exception
     */
    public function reserve(
        InventoryStock $stock,
        int            $qty,
        int            $hours = 24
    ): void
    {

        if ($stock->available_quantity < $qty) {
            throw new Exception('Insufficient stock.');
        }

        $stock->update([
            'available_quantity' => $stock->available_quantity - $qty,
            'reserved_quantity' => $stock->reserved_quantity + $qty,
            'reservation_expires_at' => now()->addHours($hours),
        ]);
    }

//    public function validateCategory(Category $category, string $operation): void
//    {
//        if ($category->tracking_type === 'serialized' && $operation === 'inventory') {
//            throw ValidationException::withMessages([
//                'category' =>
//                    'Serialized items must use assets.'
//            ]);
//        }
//
//        if (
//            $category->tracking_type
//            === 'consumable'
//            &&
//            $operation === 'asset'
//        ) {
//            throw ValidationException::withMessages([
//
//                'category' =>
//                    'Consumables must use inventory.'
//            ]);
//        }
//    }

}
