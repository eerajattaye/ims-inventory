<?php

namespace App\Services\V1;

use App\Enums\V1\InventoryTransferStatus;
use App\Enums\V2\InventoryTransactionType;
use App\Models\V1\AssetType;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransfer;
use App\Models\V1\InventoryWarehouse;
use App\Models\User;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryTransferService
{
    /**
     * Initiate a transfer request.
     * @throws Throwable
     */
    public static function requestTransfer(
        InventoryStock     $stock,
        InventoryWarehouse $toWarehouse,
        int                $quantity,
        string             $reason,
        ?string            $trackingNumber = null,
        ?float             $transferCost = null,
        ?string            $carrier = null,
        ?string            $expectedDeliveryDate = null
    ): InventoryTransfer
    {
        $fromWarehouse = $stock->warehouse;

        if ($fromWarehouse->id === $toWarehouse->id) {
            throw new Exception('Source and destination warehouses cannot be the same.');
        }

        if ($quantity <= 0) {
            throw new Exception('Quantity must be positive.');
        }

        return DB::transaction(function () use (
            $stock,
            $toWarehouse,
            $quantity,
            $reason,
            $trackingNumber,
            $transferCost,
            $carrier,
            $fromWarehouse,
            $expectedDeliveryDate
        ) {
            // Lock stock row to check fresh availability and prevent race conditions
            $stock->refresh();

            if ($stock->quantity_available < $quantity) {
                throw new Exception("Insufficient available stock. Available: {$stock->quantity_available}, Requested: {$quantity}");
            }

            // Reserve the stock
            $stock->reserve($quantity);

            $transfer = InventoryTransfer::create([
                'from_warehouse_id' => $fromWarehouse->id,
                'to_warehouse_id' => $toWarehouse->id,
                'asset_type_id' => $stock->asset_type_id,
                'quantity' => $quantity,
                'reason' => $reason,
                'requested_by' => auth()->id(),
                'status' => InventoryTransferStatus::PENDING->value,
                'tracking_number' => $trackingNumber,
                'transfer_cost' => $transferCost,
                'carrier' => $carrier,
                'expected_delivery_date' => $expectedDeliveryDate,
            ]);

            /* @var $transfer InventoryTransfer */
            $transfer->addChainOfCustodyEntry(
                action: 'Requested',
                user: auth()->user(),
                notes: $reason
            );

            return $transfer;
        });
    }

    /**
     * Approve transfer
     * @throws Exception
     * @throws Throwable
     */
    public static function approveTransfer(
        InventoryTransfer $transfer,
        User              $approver,
        ?string           $notes = null
    ): void
    {

        if (!$transfer->isPending()) {
            throw new Exception('Only pending transfers can be approved.');
        }

        DB::transaction(static function () use ($transfer, $approver, $notes): void {
            $transfer->update([
                'status' => InventoryTransferStatus::APPROVED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'notes' => $notes,
            ]);

            $transfer->addChainOfCustodyEntry(action: 'Approved', user: $approver, notes: $notes);

            // Notify requester
            Notification::make()
                ->title('Inventory Transfer Approved')
                ->body("Transfer of {$transfer->quantity} x {$transfer->assetType->name} has been approved.")
                ->success()
                ->sendToDatabase($transfer->requestedBy);
        });
    }

    /**
     * Mark transfer as in transit
     * @throws Exception
     * @throws Throwable
     */
    public static function markInTransit(
        InventoryTransfer $transfer,
        User              $shipper,
        ?string           $trackingNumber = null
    ): void
    {
        if (!$transfer->isApproved()) {
            throw new Exception('Only approved transfers can be marked in transit.');
        }

        DB::transaction(static function () use ($transfer, $trackingNumber, $shipper) {
            $transfer->status = InventoryTransferStatus::IN_TRANSIT;
            if ($trackingNumber) {
                $transfer->tracking_number = $trackingNumber;
            }
            $transfer->saveQuietly();
            $transfer->addChainOfCustodyEntry('In Transit', $shipper, "Tracking: {$transfer->tracking_number}");
        });
    }

    /**
     * Complete transfer – receive at destination warehouse
     * @throws Throwable
     */
    public static function completeTransfer(
        InventoryTransfer $transfer,
        User              $receiver
    ): void
    {
        if (!$transfer->isInTransit() && !$transfer->isApproved()) {
            throw new Exception('Only transfers in transit or approved can be completed.');
        }

        DB::transaction(static function () use ($transfer, $receiver): void {
            $fromStock = InventoryStock::where('warehouse_id', $transfer->from_warehouse_id)
                ->where('asset_type_id', $transfer->asset_type_id)
                ->lockForUpdate()
                ->first();

            if (!$fromStock) {
                throw new Exception('Source stock not found.');
            }

            // Release reservation from source
            $fromStock->releaseReservation($transfer->quantity);

            // Issue from source warehouse
            InventoryService::adjust(
                $fromStock,
                InventoryTransactionType::ISSUE->value,
                $transfer->quantity,
                [
                    'reason' => "Transfer to warehouse {$transfer->toWarehouse->name}",
                    'transfer_id' => $transfer->id,
                    'performed_by' => $receiver->id,
                ]);

            // Receive at destination warehouse
            $toStock = InventoryStock::lockForUpdate()
                ->firstOrCreate(
                    [
                        'warehouse_id' => $transfer->to_warehouse_id,
                        'asset_type_id' => $transfer->asset_type_id,
                    ],
                    [
                        'quantity_on_hand' => 0,
                        'quantity_reserved' => 0,
                        'quantity_available' => 0,
                        'reorder_point' => 0,
                        'reorder_quantity' => 0,
                        'unit_cost' => $fromStock->unit_cost ?? 0,
                    ]
                );

            /* @var $toStock InventoryStock */
            InventoryService::adjust(
                $toStock,
                InventoryTransactionType::RECEIVE->value,
                $transfer->quantity,
                [
                    'reason' => "Transfer from warehouse {$transfer->fromWarehouse->name}",
                    'transfer_id' => $transfer->id,
                    'performed_by' => $receiver->id,
                ]);

            // Update transfer record
            $transfer->update([
                'status' => InventoryTransferStatus::COMPLETED->value,
                'received_by' => $receiver->id,
                'received_at' => now(),
                'actual_delivery_date' => now(),
            ]);

            $actualReceived = $receivedQuantity ?? $transfer->quantity;

            // Update transfer record
            $transfer->update([
                'status' => InventoryTransferStatus::COMPLETED->value,
                'received_by' => $receiver->id,
                'received_at' => now(),
                'actual_delivery_date' => now(),
                'received_quantity' => $actualReceived,
                'reconciliation_notes' => $reconciliationNotes ?? null,
            ]);

            $transfer->addChainOfCustodyEntry(action: 'Completed', user: $receiver, notes: 'Received at destination');

            // Notify requester
            Notification::make()
                ->title('Inventory Transfer Completed')
                ->body("Transfer of {$transfer->quantity} x {$transfer->assetType->name} has been completed.")
                ->success()
                ->sendToDatabase($transfer->requestedBy);
        });
    }

    /**
     * Cancel transfer
     * @throws Throwable
     */
    public static function cancelTransfer(
        InventoryTransfer $transfer,
        User              $canceller,
        string            $reason
    ): void
    {
        if ($transfer->isCompleted() || $transfer->isRejected() || $transfer->status === InventoryTransferStatus::CANCELLED) {
            throw new Exception('Terminal transfers cannot be cancelled.');
        }

        DB::transaction(static function () use ($transfer, $reason,$canceller): void {
            // Release reservation if not yet issued
            if (!$transfer->isCompleted()) {
                // Find and lock the stock to cleanly reverse reservations safely
                $stock = InventoryStock::where('warehouse_id', $transfer->from_warehouse_id)
                    ->where('asset_type_id', $transfer->asset_type_id)
                    ->lockForUpdate()
                    ->first();
                if ($stock) {
                    $stock->releaseReservation($transfer->quantity);
                }
            }

            $transfer->update([
                'status' => InventoryTransferStatus::CANCELLED->value,
                'notes' => $reason,
            ]);

            $transfer->addChainOfCustodyEntry(action: 'Cancelled', user: $canceller, notes: $reason);

            Notification::make()
                ->title('Inventory Transfer Cancelled')
                ->body("Transfer of {$transfer->quantity} x {$transfer->assetType->name} has been cancelled. Reason: {$reason}")
                ->warning()
                ->sendToDatabase($transfer->requestedBy);
        });
    }

    /**
     * Reject a pending transfer and release its stock reservation.
     *
     * @throws Throwable
     */
    public static function rejectTransfer(
        InventoryTransfer $transfer,
        User $rejector,
        string $reason
    ): void {
        if (!$transfer->isPending()) {
            throw new Exception('Only pending transfers can be rejected.');
        }

        DB::transaction(static function () use ($transfer, $rejector, $reason): void {
            $lockedTransfer = InventoryTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();
            if (!$lockedTransfer->isPending()) {
                throw new Exception('Only pending transfers can be rejected.');
            }

            $stock = InventoryStock::where('warehouse_id', $lockedTransfer->from_warehouse_id)
                ->where('asset_type_id', $lockedTransfer->asset_type_id)
                ->lockForUpdate()
                ->firstOrFail();
            $stock->releaseReservation($lockedTransfer->quantity);

            $lockedTransfer->update([
                'status' => InventoryTransferStatus::REJECTED,
                'notes' => $reason,
            ]);
            $lockedTransfer->addChainOfCustodyEntry('Rejected', $rejector, $reason);
            $transfer->refresh();

            Notification::make()
                ->title('Inventory Transfer Rejected')
                ->body("Transfer of {$lockedTransfer->quantity} x {$lockedTransfer->assetType->name} was rejected. Reason: {$reason}")
                ->danger()
                ->sendToDatabase($lockedTransfer->requestedBy);
        });
    }

    /**
     * Bulk transfer multiple asset types
     *
     * @param array $items Each item must contain: asset_type_id, from_warehouse_id, to_warehouse_id, quantity
     * @param string $reason
     * @param string|null $expectedDeliveryDate
     * @return array Array of created transfers
     * @throws Exception|Throwable
     */
    public static function bulkRequestTransfer(
        array   $items,
        string  $reason,
        ?string $expectedDeliveryDate = null
    ): array
    {
        $transfers = [];
        $errors = [];

        foreach ($items as $index => $item) {
            try {
                // Validate required fields
                if (empty($item['asset_type_id']) || empty($item['from_warehouse_id']) ||
                    empty($item['to_warehouse_id']) || empty($item['quantity'])) {
                    throw new Exception("Item " . ($index + 1) . " missing required fields.");
                }

                $assetType = AssetType::find($item['asset_type_id']);
                $fromWarehouse = InventoryWarehouse::find($item['from_warehouse_id']);
                $toWarehouse = InventoryWarehouse::find($item['to_warehouse_id']);
                $quantity = (int)$item['quantity'];

                if (!$assetType) {
                    throw new Exception("Item " . ($index + 1) . ": Asset type not found.");
                }
                if (!$fromWarehouse) {
                    throw new Exception("Item " . ($index + 1) . ": Source warehouse not found.");
                }
                if (!$toWarehouse) {
                    throw new Exception("Item " . ($index + 1) . ": Destination warehouse not found.");
                }
                if ($fromWarehouse->id === $toWarehouse->id) {
                    throw new Exception("Item " . ($index + 1) . ": Source and destination warehouses cannot be the same.");
                }

                // Check stock availability
                $stock = InventoryStock::where('warehouse_id', $fromWarehouse->id)
                    ->where('asset_type_id', $assetType->id)
                    ->first();

                if (!$stock || $stock->quantity_available < $quantity) {
                    throw new Exception("Item " . ($index + 1) . ": Insufficient stock for {$assetType->name}. Available: " . ($stock->quantity_available ?? 0));
                }

                // Create individual transfer
                $transfer = self::requestTransfer(
                    stock: $stock,
                    toWarehouse: $toWarehouse,
                    quantity: $quantity,
                    reason: $reason,
                    expectedDeliveryDate: $expectedDeliveryDate
                );

                $transfers[] = $transfer;

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!empty($errors) && empty($transfers)) {
            throw new Exception("All transfers failed. Errors: " . implode("; ", $errors));
        }

        if (!empty($errors)) {
            // Partial success – notify about failures
            \Log::warning('Bulk transfer partial success', [
                'successful' => count($transfers),
                'failed' => $errors,
            ]);
        }

        return $transfers;
    }
}
