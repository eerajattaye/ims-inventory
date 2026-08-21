<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferCancelled;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTransferCancelledNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(AssetTransferCancelled $event): void
    {
        $transfer = $event->transfer;
        if (! $transfer->requestedBy?->is_active) {
            return;
        }

        Notification::make()
            ->title('Transfer Cancelled')
            ->body(
                "Transfer for asset {$transfer->asset->name} was cancelled. Reason: {$event->reason}"
            )
            ->danger()
            ->sendToDatabase($transfer->requestedBy);
    }
}
