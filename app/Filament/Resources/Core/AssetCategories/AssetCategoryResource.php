<?php

namespace App\Filament\Resources\Core\AssetCategories;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetCategories\Pages\CreateAssetCategory;
use App\Filament\Resources\Core\AssetCategories\Pages\EditAssetCategory;
use App\Filament\Resources\Core\AssetCategories\Pages\ListAssetCategories;
use App\Filament\Resources\Core\AssetCategories\Pages\ViewAssetCategory;
use App\Filament\Resources\Core\AssetCategories\Schemas\AssetCategoryForm;
use App\Filament\Resources\Core\AssetCategories\Schemas\AssetCategoryInfolist;
use App\Filament\Resources\Core\AssetCategories\Tables\AssetCategoriesTable;
use App\Models\V1\AssetCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class AssetCategoryResource extends Resource
{
    protected static ?string $model = AssetCategory::class;

    protected static ?string $modelLabel = 'Categories';

    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET_CATEGORY;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssetCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetCategoriesTable::configure($table);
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
            'index' => ListAssetCategories::route('/'),
            'create' => CreateAssetCategory::route('/create'),
            'view' => ViewAssetCategory::route('/{record}'),
            'edit' => EditAssetCategory::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])->with(['parentCategory', 'assetTypes', 'children']);
    }
}
