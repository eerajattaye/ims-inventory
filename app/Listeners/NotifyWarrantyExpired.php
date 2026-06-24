<?php

namespace App\Listeners;

use App\Events\V1\WarrantyExpired;
use App\Notifications\WarrantyExpiredNotification;
use App\Services\NotificationService;
use App\Services\V1\AlertService;

class NotifyWarrantyExpired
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
    public function handle(WarrantyExpired $event): void
    {
        AlertService::create($event->toAlert());
        $notification = new WarrantyExpiredNotification($event->warranty);
        NotificationService::sendToAdmins($notification);
    }
}
