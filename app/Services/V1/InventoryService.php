<?php

namespace App\Services\V1;

use App\Events\V1\ReorderPointReached;
use App\Events\V1\StockAdjusted;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use App\Enums\V2\InventoryTransactionType;
use Exception;

class InventoryService
{
    /**
     * @throws Exception
     */
    public static function adjust(InventoryStock $stock, string $type, int $quantity, array $meta = []): InventoryTransaction
    {
        $transactionType = InventoryTransactionType::tryFrom($type)
            ?? throw new Exception("Unsupported inventory transaction type: {$type}");

        $transaction = InventoryTransaction::apply($stock, array_merge($meta, [
            'transaction_type' => $transactionType,
            'quantity' => $quantity,
        ]));

        $stock->refresh();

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

        $stock->reserve($qty, $hours);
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
