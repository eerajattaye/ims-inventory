<?php

namespace App\Filament\Resources\System\Departments;

use App\Filament\Resources\System\Departments\Pages\CreateDepartment;
use App\Filament\Resources\System\Departments\Pages\EditDepartment;
use App\Filament\Resources\System\Departments\Pages\ListDepartments;
use App\Filament\Resources\System\Departments\Pages\ManageAsset;
use App\Filament\Resources\System\Departments\Pages\ViewDepartment;
use App\Filament\Resources\System\Departments\Schemas\DepartmentForm;
use App\Filament\Resources\System\Departments\Schemas\DepartmentInfolist;
use App\Filament\Resources\System\Departments\Tables\DepartmentsTable;
use App\Models\V1\Department;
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

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;
    protected static string|UnitEnum|null $navigationGroup = "System";
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Schema $schema): Schema
    {
        return DepartmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DepartmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DepartmentsTable::configure($table);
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
            ViewDepartment::class,
            EditDepartment::class,
            ManageAsset::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepartments::route('/'),
            'create' => CreateDepartment::route('/create'),
            'view' => ViewDepartment::route('/{record}'),
            'edit' => EditDepartment::route('/{record}/edit'),
            'assets' => ManageAsset::route('/{record}/assets'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])->with(['parentDepartment', 'headUser', 'children']);
    }
}
