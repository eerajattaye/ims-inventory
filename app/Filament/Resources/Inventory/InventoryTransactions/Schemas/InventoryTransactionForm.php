<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Schemas;

use Filament\Schemas\Schema;

class InventoryTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }
}
