<?php

namespace App\Notifications;

use App\Filament\Resources\Inventory\InventoryTransactions\InventoryTransactionResource;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use Filament\Actions\Action;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StockAdjustedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public InventoryStock $stock, public InventoryTransaction $transaction)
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
            ->title('Stock Adjusted')
            ->body("{$this->transaction->transaction_type->name}: {$this->transaction->quantity} x {$this->stock->assetType->name} at {$this->stock->warehouse->name}.")
            ->success()
            ->send()
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(fn() => InventoryTransactionResource::getUrl('view', ['record' => $this->transaction]))
            ])
            ->getDatabaseMessage();
    }
}
