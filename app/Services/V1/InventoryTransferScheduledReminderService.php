<?php

namespace App\Services\V1;

use App\Enums\V1\InventoryTransferStatus;
use App\Models\User;
use App\Models\V1\InventoryTransfer;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class InventoryTransferScheduledReminderService
{
    /**
     * Get transfers scheduled for today
     */
    public static function getTodayScheduledTransfers(): Collection
    {
        return InventoryTransfer::where('status', InventoryTransferStatus::APPROVED->value)
            ->whereDate('expected_delivery_date', today())
            ->with(['assetType', 'fromWarehouse', 'toWarehouse', 'requestedBy'])
            ->get();
    }

    /**
     * Send reminders for scheduled transfers
     */
    public static function sendScheduledReminders(): void
    {
        $transfers = self::getTodayScheduledTransfers();

        foreach ($transfers as $transfer) {
            Notification::make()
                ->title('Scheduled Transfer Reminder')
                ->body("Transfer of {$transfer->quantity} x {$transfer->assetType->name} from {$transfer->fromWarehouse->name} to {$transfer->toWarehouse->name} is scheduled for today.")
                ->warning()
                ->sendToDatabase($transfer->requestedBy);

            // Also notify warehouse managers (admins)
            $admins = User::where('type', 'admin')->where('is_active', true)->get();
            Notification::make()
                ->title('Scheduled Transfer Reminder')
                ->warning()
                ->body("Transfer #{$transfer->id} is scheduled for today.")
                ->sendToDatabase($admins);
        }
    }
}
