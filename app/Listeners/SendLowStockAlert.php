<?php

namespace App\Listeners;

use App\Events\V1\ReorderPointReached;
use App\Notifications\LowStockNotification;
use App\Services\NotificationService;
use App\Services\V1\AlertService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

class SendLowStockAlert implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(ReorderPointReached $event): void
    {
        $alert = AlertService::lowStock($event->stock);
        if ($alert->wasRecentlyCreated) {
            $notification = new LowStockNotification($event->stock);
            NotificationService::sendToAdmins($notification);
        }
        Log::warning("Low stock: {$event->stock->assetType->name} in warehouse {$event->stock->warehouse_id}");
    }
}
