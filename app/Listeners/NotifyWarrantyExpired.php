<?php

namespace App\Listeners;

use App\Events\V1\WarrantyExpired;
use App\Notifications\WarrantyExpiredNotification;
use App\Services\NotificationService;
use App\Services\V1\AlertService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class NotifyWarrantyExpired implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(WarrantyExpired $event): void
    {
        AlertService::create($event->toAlert());
        $notification = new WarrantyExpiredNotification($event->warranty);
        NotificationService::sendToAdmins($notification);
    }
}
