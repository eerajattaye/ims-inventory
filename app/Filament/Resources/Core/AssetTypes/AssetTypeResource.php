<?php

namespace App\Filament\Resources\Core\AssetTypes;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetTypes\Pages\CreateAssetType;
use App\Filament\Resources\Core\AssetTypes\Pages\EditAssetType;
use App\Filament\Resources\Core\AssetTypes\Pages\ListAssetTypes;
use App\Filament\Resources\Core\AssetTypes\Pages\ManageAssets;
use App\Filament\Resources\Core\AssetTypes\Pages\ViewAssetType;
use App\Filament\Resources\Core\AssetTypes\Schemas\AssetTypeForm;
use App\Filament\Resources\Core\AssetTypes\Schemas\AssetTypeInfolist;
use App\Filament\Resources\Core\AssetTypes\Tables\AssetTypesTable;
use App\Models\V1\AssetType;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class AssetTypeResource extends Resource
{
    protected static ?string $model = AssetType::class;

    protected static ?string $modelLabel = 'Types';

    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET_TYPE;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Schema $schema): Schema
    {
        return AssetTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewAssetType::class,
            EditAssetType::class,
            ManageAssets::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetTypes::route('/'),
            'create' => CreateAssetType::route('/create'),
            'view' => ViewAssetType::route('/{record}'),
            'edit' => EditAssetType::route('/{record}/edit'),
            'assets' => ManageAssets::route('/{record}/assets'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->with(['category', 'assets']);
    }
}
