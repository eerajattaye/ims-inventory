<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses\Pages;

use App\Filament\Resources\Inventory\InventoryWarehouses\InventoryWarehouseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoryWarehouses extends ListRecords
{
    protected static string $resource = InventoryWarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Inventory Warehouse'),
        ];
    }
}
