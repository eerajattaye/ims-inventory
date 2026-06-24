<?php

namespace App\Filament\Resources\Core\SoftwareLicenses;

use App\Enums\Icons;
use App\Filament\Resources\Core\SoftwareLicenses\Pages\CreateSoftwareLicense;
use App\Filament\Resources\Core\SoftwareLicenses\Pages\EditSoftwareLicense;
use App\Filament\Resources\Core\SoftwareLicenses\Pages\ListSoftwareLicenses;
use App\Filament\Resources\Core\SoftwareLicenses\Pages\ViewSoftwareLicense;
use App\Filament\Resources\Core\SoftwareLicenses\Schemas\SoftwareLicenseForm;
use App\Filament\Resources\Core\SoftwareLicenses\Schemas\SoftwareLicenseInfolist;
use App\Filament\Resources\Core\SoftwareLicenses\Tables\SoftwareLicensesTable;
use App\Models\V1\SoftwareLicense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class SoftwareLicenseResource extends Resource
{
    protected static ?string $model = SoftwareLicense::class;

    protected static string|BackedEnum|null $navigationIcon = Icons::KEY;
    protected static string|UnitEnum|null $navigationGroup = 'Software & Licenses';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SoftwareLicenseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SoftwareLicenseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SoftwareLicensesTable::configure($table);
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
            'index' => ListSoftwareLicenses::route('/'),
            'create' => CreateSoftwareLicense::route('/create'),
            'view' => ViewSoftwareLicense::route('/{record}'),
            'edit' => EditSoftwareLicense::route('/{record}/edit'),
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
            ->with(['vendor', 'allocations.asset', 'allocations.user']);
    }
}
