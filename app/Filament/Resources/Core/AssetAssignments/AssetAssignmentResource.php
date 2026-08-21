<?php

namespace App\Filament\Resources\Core\AssetAssignments;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetAssignments\Pages\ListAssetAssignments;
use App\Filament\Resources\Core\AssetAssignments\Pages\ViewAssetAssignment;
use App\Filament\Resources\Core\AssetAssignments\Schemas\AssetAssignmentForm;
use App\Filament\Resources\Core\AssetAssignments\Schemas\AssetAssignmentInfolist;
use App\Filament\Resources\Core\AssetAssignments\Tables\AssetAssignmentsTable;
use App\Models\V1\AssetAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AssetAssignmentResource extends Resource
{
    protected static ?string $model = AssetAssignment::class;

    protected static ?string $modelLabel = 'Assignment';

    protected static ?string $pluralModelLabel = 'Assignments';

    protected static string|BackedEnum|null $navigationIcon = Icons::USERS;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 5;
    // protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssetAssignmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssetAssignmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetAssignmentsTable::configure($table);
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
            'index' => ListAssetAssignments::route('/'),
            'view' => ViewAssetAssignment::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['asset', 'assignedByUser']);
    }
}
