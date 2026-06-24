<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Pages;

use App\Filament\Resources\Inventory\InventoryTransfers\InventoryTransferResource;
use App\Filament\Resources\Inventory\InventoryTransfers\Widgets\InventoryTransferStats;
use App\Filament\Resources\Inventory\InventoryTransfers\Widgets\TransitStatusWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoryTransfers extends ListRecords
{
    protected static string $resource = InventoryTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Inventory Transfer'),

        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            InventoryTransferStats::class
        ];
    }

}
