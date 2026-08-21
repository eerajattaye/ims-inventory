<?php

namespace App\Filament\Resources\Core\AssetAccessories;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetAccessories\Pages\CreateAssetAccessory;
use App\Filament\Resources\Core\AssetAccessories\Pages\EditAssetAccessory;
use App\Filament\Resources\Core\AssetAccessories\Pages\ListAssetAccessories;
use App\Filament\Resources\Core\AssetAccessories\Pages\ViewAssetAccessory;
use App\Filament\Resources\Core\AssetAccessories\Schemas\AssetAccessoryForm;
use App\Filament\Resources\Core\AssetAccessories\Schemas\AssetAccessoryInfolist;
use App\Filament\Resources\Core\AssetAccessories\Tables\AssetAccessoriesTable;
use App\Models\V1\AssetAccessory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AssetAccessoryResource extends Resource
{
    protected static ?string $model = AssetAccessory::class;

    protected static ?string $modelLabel = 'Accessory';

    protected static ?string $pluralModelLabel = 'Accessories';

    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET_ACCESSORY;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssetAccessoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetAccessoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetAccessoriesTable::configure($table);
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
            'index' => ListAssetAccessories::route('/'),
            'create' => CreateAssetAccessory::route('/create'),
            'view' => ViewAssetAccessory::route('/{record}'),
            'edit' => EditAssetAccessory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset']);
    }
}
