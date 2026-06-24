<?php

namespace App\Filament\Resources\Operation\WorkOrders;

use App\Filament\Resources\Operation\WorkOrders\Pages\CreateWorkOrder;
use App\Filament\Resources\Operation\WorkOrders\Pages\EditWorkOrder;
use App\Filament\Resources\Operation\WorkOrders\Pages\ListWorkOrders;
use App\Filament\Resources\Operation\WorkOrders\Pages\ViewWorkOrder;
use App\Filament\Resources\Operation\WorkOrders\Schemas\WorkOrderForm;
use App\Filament\Resources\Operation\WorkOrders\Schemas\WorkOrderInfolist;
use App\Filament\Resources\Operation\WorkOrders\Tables\WorkOrdersTable;
use App\Models\V1\WorkOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class WorkOrderResource extends Resource
{
    protected static ?string $model = WorkOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|UnitEnum|null $navigationGroup = "Operation";
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'work_order_number';

    public static function form(Schema $schema): Schema
    {
        return WorkOrderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WorkOrderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkOrdersTable::configure($table);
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
            'index' => ListWorkOrders::route('/'),
            'create' => CreateWorkOrder::route('/create'),
            'view' => ViewWorkOrder::route('/{record}'),
            'edit' => EditWorkOrder::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
