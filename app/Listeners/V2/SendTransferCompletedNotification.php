<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferCompleted;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTransferCompletedNotification implements ShouldQueue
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
    public function handle(AssetTransferCompleted $event): void
    {
        $transfer = $event->transfer;

        Notification::make()
            ->title('Transfer Completed')
            ->body(
                "Asset {$transfer->asset->name} successfully transferred to {$transfer->toLocation->name}."
            )
            ->success()
            ->sendToDatabase(
                $transfer->requestedBy
            );
    }
}
