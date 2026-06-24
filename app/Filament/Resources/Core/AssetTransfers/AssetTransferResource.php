<?php

namespace App\Filament\Resources\Core\AssetTransfers;

use UnitEnum;
use BackedEnum;
use App\Enums\Icons;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use App\Models\V1\AssetTransfer;
use App\Filament\Resources\Core\AssetTransfers\Pages\ViewAssetTransfer;
use App\Filament\Resources\Core\AssetTransfers\Pages\EditAssetTransfer;
use App\Filament\Resources\Core\AssetTransfers\Pages\ListAssetTransfers;
use App\Filament\Resources\Core\AssetTransfers\Pages\CreateAssetTransfer;
use App\Filament\Resources\Core\AssetTransfers\Schemas\AssetTransferForm;
use App\Filament\Resources\Core\AssetTransfers\Tables\AssetTransfersTable;
use App\Filament\Resources\Core\AssetTransfers\Schemas\AssetTransferInfolist;

class AssetTransferResource extends Resource
{
    protected static ?string $model = AssetTransfer::class;
    protected static ?string $modelLabel = 'Transfers';
    protected static string|BackedEnum|null $navigationIcon = Icons::TRANSFER;
    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';
    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'reason';

    public static function form(Schema $schema): Schema
    {
        return AssetTransferForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetTransferInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetTransfersTable::configure($table);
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
            'index' => ListAssetTransfers::route('/'),
            'create' => CreateAssetTransfer::route('/create'),
            'view' => ViewAssetTransfer::route('/{record}'),
            'edit' => EditAssetTransfer::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset', 'fromLocation', 'toLocation', 'requestedBy', 'approvedBy']);
    }
}
