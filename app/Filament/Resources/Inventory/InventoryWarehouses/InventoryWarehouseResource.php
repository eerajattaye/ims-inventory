<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses;

use App\Filament\Resources\Inventory\InventoryWarehouses\Pages\CreateInventoryWarehouse;
use App\Filament\Resources\Inventory\InventoryWarehouses\Pages\EditInventoryWarehouse;
use App\Filament\Resources\Inventory\InventoryWarehouses\Pages\ListInventoryWarehouses;
use App\Filament\Resources\Inventory\InventoryWarehouses\Pages\ViewInventoryWarehouse;
use App\Filament\Resources\Inventory\InventoryWarehouses\Schemas\InventoryWarehouseForm;
use App\Filament\Resources\Inventory\InventoryWarehouses\Schemas\InventoryWarehouseInfolist;
use App\Filament\Resources\Inventory\InventoryWarehouses\Tables\InventoryWarehousesTable;
use App\Models\V1\InventoryWarehouse;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class InventoryWarehouseResource extends Resource
{
    protected static ?string $model = InventoryWarehouse::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;
    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return InventoryWarehouseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryWarehouseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryWarehousesTable::configure($table);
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
            'index' => ListInventoryWarehouses::route('/'),
            'create' => CreateInventoryWarehouse::route('/create'),
            'view' => ViewInventoryWarehouse::route('/{record}'),
            'edit' => EditInventoryWarehouse::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['location', 'stocks.assetType']);
    }
}
