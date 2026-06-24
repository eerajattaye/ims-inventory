<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses\Schemas;

use App\Models\V1\InventoryWarehouse;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class InventoryWarehouseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Warehouse Overview')
                            ->description('General warehouse information and operational status.')
                            ->icon('heroicon-o-building-office-2')
                            ->compact()
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Warehouse Name')
                                    ->weight('semibold'),
                                TextEntry::make('code')
                                    ->label('Warehouse Code')
                                    ->badge()
                                    ->color('gray'),
                                TextEntry::make('type')
                                    ->label('Warehouse Type')
                                    ->badge(),
                                TextEntry::make('location.name')
                                    ->label('Linked Location')
                                    ->placeholder('No Linked Location'),
                                IconEntry::make('is_active')
                                    ->label('Status')
                                    ->boolean(),
                            ])->inlineLabel(),
                        Section::make('Stock Overview')
                            ->description('Current inventory valuation and stock summary.')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                TextEntry::make('total_stock_value')
                                    ->label('Total Stock Value')
                                    ->money(config('ims.finance.currency'))
                                    ->badge()
                                    ->color('success')
                                    ->state(function (InventoryWarehouse $record): float {
                                        return $record->stocks->sum(
                                            fn($stock) => ($stock->quantity_on_hand - $stock->quantity_reserved)
                                            * ($stock->unit_cost ?? 0)
                                        );
                                    }),
                                TextEntry::make('stocks_count')
                                    ->label('Stock Items')
                                    ->badge()
                                    ->color('primary')
                                    ->state(fn(InventoryWarehouse $record) => $record->stocks()->count()),
                            ])->inlineLabel(),
                    ]),
                Group::make()
                    ->schema([
                        Section::make('Address Information')
                            ->description('Warehouse physical and mailing address.')
                            ->icon('heroicon-o-map')
                            ->collapsible()
                            ->schema([
                                KeyValueEntry::make('address')
                                    ->hiddenLabel()
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Contact Information')
                            ->description('Warehouse operational contact details.')
                            ->icon('heroicon-o-phone')
                            ->compact()
                            ->collapsible()
                            ->schema([
                                KeyValueEntry::make('contact_info')
                                    ->hiddenLabel()
                                    ->columnSpanFull(),
                            ]),
                    ]),



                Section::make('Stock Items')
                    ->description('Detailed inventory stock information.')
                    ->icon('heroicon-o-archive-box')
                    ->collapsible()
                    ->compact()
                    ->schema([
                        RepeatableEntry::make('stocks')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('Name'),
                                TableColumn::make('On Hand'),
                                TableColumn::make('Reserved'),
                                TableColumn::make('Available'),
                                TableColumn::make('Reorder Point'),
                                TableColumn::make('Unit Cost'),
                            ])
                            ->schema([
                                TextEntry::make('assetType.name')
                                    ->label('Asset Type')
                                    ->weight('semibold'),
                                TextEntry::make('quantity_on_hand')
                                    ->label('On Hand')
                                    ->badge()
                                    ->color('primary'),
                                TextEntry::make('quantity_reserved')
                                    ->label('Reserved')
                                    ->badge()
                                    ->color('warning'),
                                TextEntry::make('quantity_available')
                                    ->label('Available')
                                    ->badge()
                                    ->color(fn($state) => $state > 0 ? 'success' : 'danger'),
                                TextEntry::make('reorder_point')
                                    ->label('Reorder Point')
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('unit_cost')
                                    ->label('Unit Cost')
                                    ->money(config('ims.finance.currency'))
                                    ->badge()
                                    ->color('gray'),
                            ]),

                    ])->columnSpanFull(),
            ]);
    }
}
