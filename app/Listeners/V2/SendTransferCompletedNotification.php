<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferCompleted;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTransferCompletedNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(AssetTransferCompleted $event): void
    {
        $transfer = $event->transfer;
        if (! $transfer->requestedBy?->is_active) {
            return;
        }

        Notification::make()
            ->title('Transfer Completed')
            ->body(
                "Asset {$transfer->asset->name} successfully transferred to {$transfer->toLocation->name}."
            )
            ->success()
            ->sendToDatabase($transfer->requestedBy);
    }
}
