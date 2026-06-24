<?php

namespace App\Filament\Resources\System\Alerts;

use App\Filament\Resources\System\Alerts\Pages\ListAlerts;
use App\Filament\Resources\System\Alerts\Pages\ViewAlert;
use App\Filament\Resources\System\Alerts\Schemas\AlertForm;
use App\Filament\Resources\System\Alerts\Schemas\AlertInfolist;
use App\Filament\Resources\System\Alerts\Tables\AlertsTable;
use App\Models\V1\Alert;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AlertResource extends Resource
{
    protected static ?string $model = Alert::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;
    protected static string|UnitEnum|null $navigationGroup = 'System';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AlertForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AlertInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlertsTable::configure($table);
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
            'index' => ListAlerts::route('/'),
            'view' => ViewAlert::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset', 'acknowledgedBy', 'resolvedBy']);
    }
}
