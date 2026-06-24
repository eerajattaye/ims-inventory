<?php

namespace App\Listeners;

use App\Models\User;
use App\Models\V1\AssetAssignment;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AssetAssignedNotification;

class SendAssetAssignedNotification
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
    public function handle(AssetAssignment $event): void
    {
        $admins = User::where('type', 'admin')->get();
        Notification::send($admins, new AssetAssignedNotification($event->asset, $event->assignment));
    }
}
