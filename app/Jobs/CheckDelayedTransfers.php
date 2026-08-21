<?php

namespace App\Jobs;

use App\Enums\V1\InventoryTransferStatus;
use App\Models\User;
use App\Models\V1\InventoryTransfer;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CheckDelayedTransfers implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    /** @var array<int, int> */
    public array $backoff = [10, 60, 300];

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find transfers that are in transit or approved but past expected delivery date
        $delayedTransfers = InventoryTransfer::whereIn('status', [
            InventoryTransferStatus::APPROVED->value,
            InventoryTransferStatus::IN_TRANSIT->value,
        ])
            ->whereNotNull('expected_delivery_date')
            ->whereDate('expected_delivery_date', '<', now())
            ->where(function ($query): void {
                $query->whereNull('delay_notification_sent_at')
                    ->orWhereDate('delay_notification_sent_at', '<', today());
            })
            ->with(['requestedBy', 'fromWarehouse', 'toWarehouse', 'assetType'])
            ->chunkById(100, static function ($transfers): void {
                $admins = User::where('type', 'admin')->where('is_active', true)->get();

                foreach ($transfers as $transfer) {
                    $daysDelayed = $transfer->expected_delivery_date->diffInDays(today());
                    $recipients = $admins
                        ->when($transfer->requestedBy?->is_active, fn ($users) => $users->push($transfer->requestedBy))
                        ->unique('id')
                        ->values();

                    if ($recipients->isNotEmpty()) {
                        Notification::make()
                            ->warning()
                            ->title('Transfer Delayed')
                            ->body("Transfer of {$transfer->quantity} x {$transfer->assetType?->name} from {$transfer->fromWarehouse?->name} to {$transfer->toWarehouse?->name} is {$daysDelayed} days overdue.")
                            ->sendToDatabase($recipients);
                    }

                    $transfer->forceFill(['delay_notification_sent_at' => now()])->saveQuietly();

                    Log::warning('Transfer delayed', [
                        'transfer_id' => $transfer->id,
                        'expected_delivery_date' => $transfer->expected_delivery_date,
                        'days_delayed' => $daysDelayed,
                    ]);
                }
            });
    }
}
