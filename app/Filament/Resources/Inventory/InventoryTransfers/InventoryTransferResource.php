<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers;

use App\Filament\Resources\Inventory\InventoryTransfers\Pages\CreateInventoryTransfer;
use App\Filament\Resources\Inventory\InventoryTransfers\Pages\EditInventoryTransfer;
use App\Filament\Resources\Inventory\InventoryTransfers\Pages\ListInventoryTransfers;
use App\Filament\Resources\Inventory\InventoryTransfers\Pages\ViewInventoryTransfer;
use App\Filament\Resources\Inventory\InventoryTransfers\Schemas\InventoryTransferForm;
use App\Filament\Resources\Inventory\InventoryTransfers\Schemas\InventoryTransferInfolist;
use App\Filament\Resources\Inventory\InventoryTransfers\Tables\InventoryTransfersTable;
use App\Models\V1\InventoryTransfer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class InventoryTransferResource extends Resource
{
    protected static ?string $model = InventoryTransfer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'asset_type_id';

    public static function form(Schema $schema): Schema
    {
        return InventoryTransferForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryTransferInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryTransfersTable::configure($table);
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
            'index' => ListInventoryTransfers::route('/'),
            'create' => CreateInventoryTransfer::route('/create'),
            'view' => ViewInventoryTransfer::route('/{record}'),
            'edit' => EditInventoryTransfer::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['assetType', 'fromWarehouse', 'toWarehouse', 'requestedBy', 'approvedBy', 'receivedBy']);
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Asset' => $record->assetType->name,
            'To Warehouse' => $record->toWarehouse->name,
        ];
    }
}
