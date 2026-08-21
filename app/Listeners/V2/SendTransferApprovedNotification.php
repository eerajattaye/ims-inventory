<?php

namespace App\Listeners\V2;

use App\Events\V1\AssetTransferApproved;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTransferApprovedNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(AssetTransferApproved $event): void
    {
        $transfer = $event->transfer;
        if (! $transfer->requestedBy?->is_active) {
            return;
        }

        Notification::make()
            ->title('Transfer Approved')
            ->body(
                "Asset {$transfer->asset->name} transfer to {$transfer->toLocation->name} has been approved."
            )
            ->success()
            ->sendToDatabase($transfer->requestedBy);
    }
}
