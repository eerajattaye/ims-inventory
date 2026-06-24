<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses\Pages;

use App\Filament\Resources\Inventory\InventoryWarehouses\InventoryWarehouseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryWarehouse extends ViewRecord
{
    protected static string $resource = InventoryWarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
