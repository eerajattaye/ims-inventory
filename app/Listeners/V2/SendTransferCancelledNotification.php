<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferCancelled;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTransferCancelledNotification implements ShouldQueue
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
    public function handle(AssetTransferCancelled $event): void
    {
        $transfer = $event->transfer;

        Notification::make()
            ->title('Transfer Cancelled')
            ->body(
                "Transfer for asset {$transfer->asset->name} was cancelled. Reason: {$event->reason}"
            )
            ->danger()
            ->sendToDatabase(
                $transfer->requestedBy
            );
    }
}
