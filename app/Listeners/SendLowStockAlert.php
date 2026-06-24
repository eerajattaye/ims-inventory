<?php

namespace App\Listeners;

use App\Events\V1\ReorderPointReached;
use App\Notifications\LowStockNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendLowStockAlert
{
    public function handle(ReorderPointReached $event): void
    {
        \App\Services\V1\AlertService::lowStock($event->stock);
        $notification = new LowStockNotification($event->stock);
        NotificationService::sendToAdmins($notification);
        Log::warning("Low stock: {$event->stock->assetType->name} in warehouse {$event->stock->warehouse_id}");
    }
}
