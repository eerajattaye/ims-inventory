<?php

namespace App\Notifications;

use App\Models\V1\InventoryStock;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public InventoryStock $stock)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return \Filament\Notifications\Notification::make()
            ->title('Asset Assigned')
            ->body("Low Stock Alert: {$this->stock->assetType->name}")
            ->icon('heroicon-o-computer-desktop')
            ->success()
            ->getDatabaseMessage();
    }
}
