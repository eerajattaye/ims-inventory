<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\AssetAssignment;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AssetAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Asset $asset, public AssetAssignment $assignment)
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
    public function toDatabase(User $notifiable): array
    {

        $assignableName = match ($this->assignment->assignment_type) {
            User::class, Department::class, Location::class => $this->assignment->assignable?->name,
            WorkOrder::class => $this->assignment->assignable?->title,
            default => 'Unknown',
        };

        return \Filament\Notifications\Notification::make()
            ->title('Asset Assigned')
            ->body("Asset '{$this->asset->name}' has been assigned to {$assignableName}.")
            ->icon('heroicon-o-computer-desktop')
            ->success()
            ->getDatabaseMessage();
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
