<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Pages;

use App\Filament\Resources\Inventory\InventoryStocks\InventoryStockResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryStock extends ViewRecord
{
    protected static string $resource = InventoryStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
