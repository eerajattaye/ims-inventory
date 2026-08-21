<?php

namespace App\Filament\Resources\Core\Assets;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Pages\AssetLifeCycleEvent;
use App\Filament\Resources\Core\Assets\Pages\CreateAsset;
use App\Filament\Resources\Core\Assets\Pages\EditAsset;
use App\Filament\Resources\Core\Assets\Pages\ListAssets;
use App\Filament\Resources\Core\Assets\Pages\ViewAsset;
use App\Filament\Resources\Core\Assets\Schemas\AssetForm;
use App\Filament\Resources\Core\Assets\Schemas\AssetInfolist;
use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Models\V1\Asset;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Schema $schema): Schema
    {
        return AssetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        $items = [
            ViewAsset::class,
        ];

        $asset = $page->getRecord();
        if (! $asset || ! $asset->assignments()->where('is_active', true)->exists()) {
            $items[] = EditAsset::class;
        }
        $items = array_merge($items, [AssetLifeCycleEvent::class]);

        return $page->generateNavigationItems($items);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssets::route('/'),
            'create' => CreateAsset::route('/create'),
            'view' => ViewAsset::route('/{record}'),
            'edit' => EditAsset::route('/{record}/edit'),
            'lifecycle_events' => AssetLifeCycleEvent::route('/{record}/lifecycle_events'),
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
            ->with([
                'assetType',
                'category',
                'location',
                'assignments' => fn ($q) => $q->where('is_active', true)->with('assignable'),
                'components',
                'accessories',
                'warranties' => fn ($q) => $q->where('status', 'active'),
                'vendor',
            ]);
    }
}
