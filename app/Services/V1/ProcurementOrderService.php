<?php

namespace App\Services\V1;

use App\Enums\V1\ProcurementItemStatus;
use App\Enums\V1\ProcurementOrderStatus;
use App\Models\V1\InventoryWarehouse;
use App\Models\V1\ProcurementOrder;
use Exception;
use Illuminate\Support\Facades\DB;

class ProcurementOrderService
{

    /**
     * @throws \Throwable
     */
    public static function receiveItem(ProcurementOrder $order, array $data): void
    {
        DB::transaction(function () use ($order, $data): void {
            $warehouseId = $order->default_warehouse_id ?? InventoryWarehouse::where('is_active', true)->first()?->id;

            if (!$warehouseId) {
                throw new Exception('Please set a default warehouse for this order or ensure at least one active warehouse exists.');
            }

            foreach ($order->items as $item) {
                $key = "item_{$item->id}";
                $qty = $data[$key] ?? 0;
                if ($qty > 0) {
                    // Update item received quantity
                    $item->quantity_received += $qty;
                    if ($item->quantity_received >= $item->quantity_ordered) {
                        $item->status = ProcurementItemStatus::RECEIVED->value;
                    } else {
                        $item->status = ProcurementItemStatus::PARTIALLY_RECEIVED->value;
                    }
                    $item->save();

                    // Update inventory stock
                    $stock = \App\Models\V1\InventoryStock::firstOrCreate(
                        [
                            'warehouse_id' => $order->default_warehouse_id, // You may need to set default warehouse
                            'asset_type_id' => $item->asset_type_id,
                        ],
                        [
                            'quantity_on_hand' => 0,
                            'quantity_reserved' => 0,
                            'quantity_available' => 0,
                            'reorder_point' => 0,
                            'reorder_quantity' => 0,
                            'unit_cost' => $item->unit_cost,
                        ]
                    );

                    InventoryService::adjust($stock, 'receive', $qty, [
                        'reason' => 'Procurement order receipt',
                        'procurement_order_id' => $order->id,
                        'performed_by' => auth()->id(),
                        'reference_number' => $order->order_number,
                    ]);

                    // Optionally create asset records if needed
                    // For purchased assets, you could loop $qty times and create asset records
                }
            }
            // Update order status
            $allReceived = $order->items()->where('status', '!=', ProcurementItemStatus::RECEIVED->value)->doesntExist();
            if ($allReceived) {
                $order->status = ProcurementOrderStatus::RECEIVED->value;
            } else {
                $order->status = ProcurementOrderStatus::PARTIALLY_RECEIVED->value;
            }
            $order->actual_delivery_date = now();
            $order->save();
        });
    }
}
