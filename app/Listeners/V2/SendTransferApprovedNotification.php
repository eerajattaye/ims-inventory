<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferApproved;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTransferApprovedNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AssetTransferApproved $event): void
    {
        $transfer = $event->transfer;

        Notification::make()
            ->title('Transfer Approved')
            ->body(
                "Asset {$transfer->asset->name} transfer to {$transfer->toLocation->name} has been approved."
            )
            ->success()
            ->sendToDatabase(
                $transfer->requestedBy
            );
    }
}
