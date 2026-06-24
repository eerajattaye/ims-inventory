<?php

namespace App\Jobs;

use App\Enums\V1\InventoryTransferStatus;
use App\Models\V1\InventoryTransfer;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Log;

class CheckDelayedTransfers implements ShouldQueue
{
    use Queueable, Dispatchable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find transfers that are in transit or approved but past expected delivery date
        $delayedTransfers = InventoryTransfer::whereIn('status', [
            InventoryTransferStatus::APPROVED->value,
            InventoryTransferStatus::IN_TRANSIT->value,
        ])
            ->whereNotNull('expected_delivery_date')
            ->whereDate('expected_delivery_date', '<', now())
            ->with(['requestedBy', 'fromWarehouse', 'toWarehouse', 'assetType'])
            ->get();

        if ($delayedTransfers->isEmpty()) {
            Log::info('No delayed transfers found.');
            return;
        }

        foreach ($delayedTransfers as $transfer) {
            $daysDelayed = now()->diffInDays($transfer->expected_delivery_date);

            // Notify requester
            Notification::make()
                ->title("⚠️ Transfer Delayed")
                ->body("Transfer of {$transfer->quantity} x {$transfer->assetType->name} from {$transfer->fromWarehouse->name} to {$transfer->toWarehouse->name} is {$daysDelayed} days overdue.")
                ->sendToDatabase($transfer->requestedBy);

            // Notify all admins
            $admins = \App\Models\User::where('type', 'admin')->get();
            Notification::make()
                ->title("⚠️ Transfer Delayed")
                ->body("Transfer #{$transfer->id} is {$daysDelayed} days overdue.")
                ->sendToDatabase($admins);

            Log::warning('Transfer delayed', [
                'transfer_id' => $transfer->id,
                'expected_delivery_date' => $transfer->expected_delivery_date,
                'days_delayed' => $daysDelayed,
            ]);
        }
    }
}
