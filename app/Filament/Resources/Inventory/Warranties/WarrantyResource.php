<?php

namespace App\Filament\Resources\Inventory\Warranties;

use App\Filament\Resources\Inventory\Warranties\Pages\CreateWarranty;
use App\Filament\Resources\Inventory\Warranties\Pages\EditWarranty;
use App\Filament\Resources\Inventory\Warranties\Pages\ListWarranties;
use App\Filament\Resources\Inventory\Warranties\Pages\ViewWarranty;
use App\Filament\Resources\Inventory\Warranties\Schemas\WarrantyForm;
use App\Filament\Resources\Inventory\Warranties\Schemas\WarrantyInfolist;
use App\Filament\Resources\Inventory\Warranties\Tables\WarrantiesTable;
use App\Models\V1\Warranty;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class WarrantyResource extends Resource
{
    protected static ?string $model = Warranty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;
    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'warranty_number';

    public static function form(Schema $schema): Schema
    {
        return WarrantyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WarrantyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WarrantiesTable::configure($table);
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
            'index' => ListWarranties::route('/'),
            'create' => CreateWarranty::route('/create'),
            'view' => ViewWarranty::route('/{record}'),
            'edit' => EditWarranty::route('/{record}/edit'),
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
            ->with(['asset', 'vendor']);
    }
}
