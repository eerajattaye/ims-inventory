<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Pages;

use App\Filament\Resources\Inventory\InventoryStocks\InventoryStockResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryStock extends CreateRecord
{
    protected static string $resource = InventoryStockResource::class;
}
