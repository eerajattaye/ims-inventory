<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Pages;

use App\Filament\Resources\Inventory\InventoryStocks\InventoryStockResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoryStocks extends ListRecords
{
    protected static string $resource = InventoryStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Inventory Stock'),
        ];
    }
}
