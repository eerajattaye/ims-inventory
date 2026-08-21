<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions;

use App\Filament\Resources\Inventory\InventoryTransactions\Pages\CreateInventoryTransaction;
use App\Filament\Resources\Inventory\InventoryTransactions\Pages\EditInventoryTransaction;
use App\Filament\Resources\Inventory\InventoryTransactions\Pages\ListInventoryTransactions;
use App\Filament\Resources\Inventory\InventoryTransactions\Pages\ViewInventoryTransaction;
use App\Filament\Resources\Inventory\InventoryTransactions\Schemas\InventoryTransactionForm;
use App\Filament\Resources\Inventory\InventoryTransactions\Schemas\InventoryTransactionInfolist;
use App\Filament\Resources\Inventory\InventoryTransactions\Tables\InventoryTransactionsTable;
use App\Models\V1\InventoryTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Override;
use UnitEnum;

class InventoryTransactionResource extends Resource
{
    protected static ?string $model = InventoryTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'reference_number';

    public static function form(Schema $schema): Schema
    {
        return InventoryTransactionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryTransactionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryTransactionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventoryTransactions::route('/'),
            // 'create' => CreateInventoryTransaction::route('/create'),
            'view' => ViewInventoryTransaction::route('/{record}'),
            // 'edit' => EditInventoryTransaction::route('/{record}/edit'),
        ];
    }

    #[Override]
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['warehouse', 'assetType', 'fromWarehouse', 'toWarehouse', 'asset', 'workOrder', 'performedByUser'])
            ->latest();
    }
}
