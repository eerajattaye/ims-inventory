<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferRequested;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTransferRequestNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(AssetTransferRequested $event): void
    {
        $transfer = $event->transfer;
        if (! $transfer->requestedBy?->is_active) {
            return;
        }

        Notification::make()
            ->title('Transfer Request')
            ->body(
                "Transfer for Asset {$transfer->asset->name} requested by {$transfer->requestedBy->name}"
            )
            ->success()
            ->sendToDatabase($transfer->requestedBy);
    }
}
