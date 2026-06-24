<?php

namespace App\Console\Commands;

use App\Models\V1\InventoryStock;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:clear-expired-reservations')]
#[Description('Command description')]
class ClearExpiredReservations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        InventoryStock::query()
            ->whereNotNull('reservation_expires_at')
            ->where(
                'reservation_expires_at',
                '<=',
                now()
            )
            ->where('quantity_reserved', '>', 0)
            ->chunkById(100, function ($stocks): void {
                foreach ($stocks as $stock) {
                    $stock->update([
                        'quantity_available' => $stock->quantity_available + $stock->quantity_reserved,
                        'quantity_reserved' => 0,
                        'reservation_expires_at' => null,
                    ]);
                }
            });

        return self::SUCCESS;
    }
}
