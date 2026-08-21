<?php

namespace App\Notifications;

use App\Models\V1\Warranty;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WarrantyExpiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Warranty $warranty)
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
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Warranty Expired: {$this->warranty->asset->name}")
            ->line("The warranty for asset '{$this->warranty->asset->name}' has expired.")
            ->line('Warranty type: '.($this->warranty->type?->getLabel() ?? $this->warranty->type?->value ?? 'Unknown'))
            ->line('Expired on: '.$this->warranty->end_date?->toDateString())
            ->action('View Asset', url("/admin/assets/{$this->warranty->asset_id}"));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
