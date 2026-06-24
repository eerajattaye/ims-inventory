<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Pages;

use App\Filament\Resources\Inventory\InventoryTransactions\InventoryTransactionResource;
use Filament\Resources\Pages\ListRecords;

class ListInventoryTransactions extends ListRecords
{
    protected static string $resource = InventoryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
