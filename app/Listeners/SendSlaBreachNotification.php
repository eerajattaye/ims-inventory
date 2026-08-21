<?php

namespace App\Listeners;

use App\Events\V1\SlaBreached;
use App\Notifications\SlaBreachNotification;
use App\Services\NotificationService;
use App\Services\V1\AlertService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendSlaBreachNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(SlaBreached $event): void
    {
        $alert = AlertService::slaBreach($event->workOrder, $event->type);
        if ($alert->wasRecentlyCreated) {
            $notification = new SlaBreachNotification($event->workOrder, $event->type);
            NotificationService::sendToAdmins($notification);
        }
    }
}
