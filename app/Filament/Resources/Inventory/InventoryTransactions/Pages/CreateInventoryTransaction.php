<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Pages;

use App\Filament\Resources\Inventory\InventoryTransactions\InventoryTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryTransaction extends CreateRecord
{
    protected static string $resource = InventoryTransactionResource::class;
}
