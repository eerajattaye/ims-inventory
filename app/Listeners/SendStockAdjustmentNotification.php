<?php

namespace App\Listeners;

use App\Events\V1\StockAdjusted;
use App\Models\User;
use App\Notifications\StockAdjustedNotification;
use Illuminate\Support\Facades\Notification;

class SendStockAdjustmentNotification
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
    public function handle(StockAdjusted $event): void
    {
        $admins = User::where('type', 'admin')->get();
        Notification::send($admins, new StockAdjustedNotification($event->stock, $event->transaction));
    }
}
