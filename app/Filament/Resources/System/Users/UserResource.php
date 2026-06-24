<?php

namespace App\Filament\Resources\System\Users;

use UnitEnum;
use BackedEnum;
use App\Models\User;
use App\Enums\Icons;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\System\Users\Pages\CreateUser;
use App\Filament\Resources\System\Users\Pages\EditUser;
use App\Filament\Resources\System\Users\Pages\ListUsers;
use App\Filament\Resources\System\Users\Pages\ViewUser;
use App\Filament\Resources\System\Users\Schemas\UserForm;
use App\Filament\Resources\System\Users\Schemas\UserInfolist;
use App\Filament\Resources\System\Users\Tables\UsersTable;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Icons::USERS;
    protected static string|UnitEnum|null $navigationGroup = 'System';
    protected static ?int $navigationSort = 10;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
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
                'defaultLocation',
                'assignedAssets',
                'requestedWorkOrders',
                'assignedWorkOrders',
                'requestedProcurementOrders',
                'performedInventoryTransactions',
                'performedMaintenanceRecords',
                'acknowledgedAlerts',
                'headedDepartment',
            ]);
    }
}
