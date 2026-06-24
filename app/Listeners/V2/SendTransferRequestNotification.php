<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferRequested;
use Filament\Notifications\Notification;

class SendTransferRequestNotification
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
    public function handle(AssetTransferRequested $event): void
    {
        $transfer = $event->transfer;
        Notification::make()
            ->title('Transfer Request')
            ->body(
                "Transfer for Asset {$transfer->asset->name} requested by {$transfer->requestedBy->name}"
            )
            ->success()
            ->sendToDatabase(
                $transfer->requestedBy
            );
    }
}
