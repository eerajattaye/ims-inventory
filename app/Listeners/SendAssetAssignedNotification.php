<?php

namespace App\Listeners;

use App\Events\V1\AssetAssigned;
use App\Models\User;
use App\Notifications\AssetAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Notification;

class SendAssetAssignedNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(AssetAssigned $event): void
    {
        $assignment = $event->assignment->loadMissing(['asset', 'assignable']);
        $recipients = User::query()
            ->where('is_active', true)
            ->where(function ($query) use ($assignment): void {
                $query->where('type', 'admin');

                if ($assignment->assignable_type === User::class) {
                    $query->orWhereKey($assignment->assignable_id);
                }
            })
            ->get();

        Notification::send($recipients, new AssetAssignedNotification($assignment->asset, $assignment));
    }
}
