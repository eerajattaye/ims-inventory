<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Widgets;

use App\Enums\V1\InventoryTransferStatus;
use App\Models\V1\InventoryTransfer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryTransferStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('In-Transit Transfers',
                InventoryTransfer::where('status', InventoryTransferStatus::IN_TRANSIT->value)->count()
            )
                ->description('Currently in transit')
                ->icon('heroicon-o-truck')
                ->color('warning'),

            Stat::make('Delayed Transfers',
                InventoryTransfer::whereIn('status', [InventoryTransferStatus::APPROVED->value, InventoryTransferStatus::IN_TRANSIT->value])
                    ->whereDate('expected_delivery_date', '<', now())
                    ->count()
            )
                ->description('Past expected delivery date')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
