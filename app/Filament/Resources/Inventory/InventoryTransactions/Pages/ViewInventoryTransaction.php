<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Pages;

use App\Filament\Resources\Inventory\InventoryTransactions\InventoryTransactionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryTransaction extends ViewRecord
{
    protected static string $resource = InventoryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
