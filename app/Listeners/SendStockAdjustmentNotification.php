<?php

namespace App\Listeners;

use App\Events\V1\StockAdjusted;
use App\Models\User;
use App\Notifications\StockAdjustedNotification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Notification;

class SendStockAdjustmentNotification implements ShouldQueueAfterCommit
{
    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    public function handle(StockAdjusted $event): void
    {
        $admins = User::where('type', 'admin')->where('is_active', true)->get();
        Notification::send($admins, new StockAdjustedNotification($event->stock, $event->transaction));
    }
}
