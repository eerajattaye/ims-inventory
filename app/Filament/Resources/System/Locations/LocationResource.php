<?php

namespace App\Filament\Resources\System\Locations;

use App\Filament\Resources\System\Locations\Pages\CreateLocation;
use App\Filament\Resources\System\Locations\Pages\EditLocation;
use App\Filament\Resources\System\Locations\Pages\ListLocations;
use App\Filament\Resources\System\Locations\Pages\ManageAssets;
use App\Filament\Resources\System\Locations\Pages\ManageWarehouses;
use App\Filament\Resources\System\Locations\Pages\ManageWorkOrders;
use App\Filament\Resources\System\Locations\Pages\ViewLocation;
use App\Filament\Resources\System\Locations\Schemas\LocationForm;
use App\Filament\Resources\System\Locations\Schemas\LocationInfolist;
use App\Filament\Resources\System\Locations\Tables\LocationsTable;
use App\Models\V1\Location;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;
    protected static string|UnitEnum|null $navigationGroup = 'System';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Schema $schema): Schema
    {
        return LocationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LocationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LocationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewLocation::class,
            EditLocation::class,
            ManageAssets::class,
            ManageWarehouses::class,
            ManageWorkOrders::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocations::route('/'),
            'create' => CreateLocation::route('/create'),
            'view' => ViewLocation::route('/{record}'),
            'edit' => EditLocation::route('/{record}/edit'),
            'assets' => ManageAssets::route('/{record}/assets'),
            'warehouses' => ManageWarehouses::route('/{record}/warehouses'),
            'work-orders' => ManageWorkOrders::route('/{record}/work-orders'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])->with(['parentLocation', 'children']);
    }
}
