<?php

namespace App\Filament\Resources\Core\AssetComponents;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetComponents\Pages\CreateAssetComponent;
use App\Filament\Resources\Core\AssetComponents\Pages\EditAssetComponent;
use App\Filament\Resources\Core\AssetComponents\Pages\ListAssetComponents;
use App\Filament\Resources\Core\AssetComponents\Pages\ViewAssetComponent;
use App\Filament\Resources\Core\AssetComponents\Schemas\AssetComponentForm;
use App\Filament\Resources\Core\AssetComponents\Schemas\AssetComponentInfolist;
use App\Filament\Resources\Core\AssetComponents\Tables\AssetComponentsTable;
use App\Models\V1\AssetComponent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AssetComponentResource extends Resource
{
    protected static ?string $model = AssetComponent::class;

    protected static ?string $modelLabel = 'Component';

    protected static ?string $pluralModelLabel = 'Components';

    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET_COMPONENT;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssetComponentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetComponentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetComponentsTable::configure($table);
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
            'index' => ListAssetComponents::route('/'),
            'create' => CreateAssetComponent::route('/create'),
            'view' => ViewAssetComponent::route('/{record}'),
            'edit' => EditAssetComponent::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset', 'componentType', 'redundantComponent']);
    }
}
