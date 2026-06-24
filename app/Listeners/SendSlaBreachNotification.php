<?php

namespace App\Listeners;

use App\Events\V1\SlaBreached;
use App\Notifications\SlaBreachNotification;
use App\Services\NotificationService;
use App\Services\V1\AlertService;

class SendSlaBreachNotification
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
    public function handle(SlaBreached $event): void
    {
        AlertService::create($event->toAlert());
        $notification = new SlaBreachNotification($event->workOrder, $event->type);
        NotificationService::sendToAdmins($notification);
    }
}
