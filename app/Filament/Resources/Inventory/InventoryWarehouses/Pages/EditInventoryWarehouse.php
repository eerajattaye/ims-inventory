<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses\Pages;

use App\Filament\Resources\Inventory\InventoryWarehouses\InventoryWarehouseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditInventoryWarehouse extends EditRecord
{
    protected static string $resource = InventoryWarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
