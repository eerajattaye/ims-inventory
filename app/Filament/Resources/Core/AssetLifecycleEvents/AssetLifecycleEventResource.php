<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetLifecycleEvents\Pages\ListAssetLifecycleEvents;
use App\Filament\Resources\Core\AssetLifecycleEvents\Pages\ViewAssetLifecycleEvent;
use App\Filament\Resources\Core\AssetLifecycleEvents\Schemas\AssetLifecycleEventForm;
use App\Filament\Resources\Core\AssetLifecycleEvents\Schemas\AssetLifecycleEventInfolist;
use App\Filament\Resources\Core\AssetLifecycleEvents\Tables\AssetLifecycleEventsTable;
use App\Models\V1\AssetLifecycleEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AssetLifecycleEventResource extends Resource
{
    protected static ?string $model = AssetLifecycleEvent::class;

    protected static ?string $modelLabel = 'Lifecycle Events';

    protected static string|BackedEnum|null $navigationIcon = Icons::CALENDAR;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 8;

    protected static ?string $recordTitleAttribute = 'description';

    public static function form(Schema $schema): Schema
    {
        return AssetLifecycleEventForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetLifecycleEventInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetLifecycleEventsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetLifecycleEvents::route('/'),
            'view' => ViewAssetLifecycleEvent::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['asset'])
            ->latest();
    }
}
