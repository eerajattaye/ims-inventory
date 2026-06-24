<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords;

use App\Filament\Resources\Inventory\MaintenanceRecords\Pages\CreateMaintenanceRecord;
use App\Filament\Resources\Inventory\MaintenanceRecords\Pages\EditMaintenanceRecord;
use App\Filament\Resources\Inventory\MaintenanceRecords\Pages\ListMaintenanceRecords;
use App\Filament\Resources\Inventory\MaintenanceRecords\Pages\ViewMaintenanceRecord;
use App\Filament\Resources\Inventory\MaintenanceRecords\Schemas\MaintenanceRecordForm;
use App\Filament\Resources\Inventory\MaintenanceRecords\Schemas\MaintenanceRecordInfolist;
use App\Filament\Resources\Inventory\MaintenanceRecords\Tables\MaintenanceRecordsTable;
use App\Models\V1\MaintenanceRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MaintenanceRecordResource extends Resource
{
    protected static ?string $model = MaintenanceRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;
    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';
    protected static ?int $navigationSort = 4;
    // protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MaintenanceRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MaintenanceRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaintenanceRecordsTable::configure($table);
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
            'index' => ListMaintenanceRecords::route('/'),
            'create' => CreateMaintenanceRecord::route('/create'),
            'view' => ViewMaintenanceRecord::route('/{record}'),
            'edit' => EditMaintenanceRecord::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset', 'workOrder', 'vendor', 'performedByUser']);
    }
}
