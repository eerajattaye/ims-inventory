<?php

namespace App\Filament\Resources\Operation\ProcurementOrders;

use App\Enums\Icons;
use App\Filament\Resources\Operation\ProcurementOrders\Pages\CreateProcurementOrder;
use App\Filament\Resources\Operation\ProcurementOrders\Pages\EditProcurementOrder;
use App\Filament\Resources\Operation\ProcurementOrders\Pages\ListProcurementOrders;
use App\Filament\Resources\Operation\ProcurementOrders\Pages\ViewProcurementOrder;
use App\Filament\Resources\Operation\ProcurementOrders\Schemas\ProcurementOrderForm;
use App\Filament\Resources\Operation\ProcurementOrders\Schemas\ProcurementOrderInfolist;
use App\Filament\Resources\Operation\ProcurementOrders\Tables\ProcurementOrdersTable;
use App\Models\V1\ProcurementOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProcurementOrderResource extends Resource
{
    protected static ?string $model = ProcurementOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Icons::CART;
    protected static ?string $navigationLabel = 'Procurements';
    protected static string|UnitEnum|null $navigationGroup = "Operation";
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Schema $schema): Schema
    {
        return ProcurementOrderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProcurementOrderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementOrdersTable::configure($table);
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
            'index' => ListProcurementOrders::route('/'),
            'create' => CreateProcurementOrder::route('/create'),
            'view' => ViewProcurementOrder::route('/{record}'),
            'edit' => EditProcurementOrder::route('/{record}/edit'),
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
            ->with(['vendor', 'items.assetType']);
    }
}
