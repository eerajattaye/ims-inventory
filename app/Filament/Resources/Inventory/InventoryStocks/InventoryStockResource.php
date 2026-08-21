<?php

namespace App\Filament\Resources\Inventory\InventoryStocks;

use App\Filament\Resources\Inventory\InventoryStocks\Pages\CreateInventoryStock;
use App\Filament\Resources\Inventory\InventoryStocks\Pages\EditInventoryStock;
use App\Filament\Resources\Inventory\InventoryStocks\Pages\ListInventoryStocks;
use App\Filament\Resources\Inventory\InventoryStocks\Pages\ViewInventoryStock;
use App\Filament\Resources\Inventory\InventoryStocks\Schemas\InventoryStockForm;
use App\Filament\Resources\Inventory\InventoryStocks\Schemas\InventoryStockInfolist;
use App\Filament\Resources\Inventory\InventoryStocks\Tables\InventoryStocksTable;
use App\Models\V1\InventoryStock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class InventoryStockResource extends Resource
{
    protected static ?string $model = InventoryStock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?int $navigationSort = 1;
    // protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return InventoryStockForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryStockInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryStocksTable::configure($table);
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
            'index' => ListInventoryStocks::route('/'),
            'create' => CreateInventoryStock::route('/create'),
            'view' => ViewInventoryStock::route('/{record}'),
            'edit' => EditInventoryStock::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['warehouse', 'assetType', 'transactions']);
    }
}
