<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\AnonymousNotifiable;

class NotificationService
{
    public static function sendToAdmins($notification): void
    {
        $admins = User::where('type', 'admin')->where('is_active', true)->get();
        Notification::send($admins, $notification);
    }
}
