<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Schemas;

use App\Enums\Icons;
use App\Filament\Resources\Inventory\InventoryTransactions\InventoryTransactionResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InventoryStockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Stock Overview')
                    ->description('Inventory stock information and warehouse allocation.')
                    ->icon('heroicon-o-cube')
                    ->schema([
                        TextEntry::make('warehouse.name')
                            ->label('Warehouse')
                            ->weight('bold'),

                        TextEntry::make('assetType.name')
                            ->label('Asset Type')
                            ->weight('bold'),

                        TextEntry::make('quantity_on_hand')
                            ->label('Quantity On Hand')
                            ->suffix(' Units'),

                        TextEntry::make('quantity_reserved')
                            ->label('Reserved Quantity')
                            ->suffix(' Units'),

                        TextEntry::make('quantity_available')
                            ->label('Available Quantity')
                            ->color(fn($state) => $state > 0 ? 'success' : 'danger')
                            ->suffix(' Units'),

                        TextEntry::make('reorder_point')
                            ->label('Reorder Point')
                            ->suffix(' Units'),

                        TextEntry::make('reorder_quantity')
                            ->label('Reorder Quantity')
                            ->color('gray')
                            ->suffix(' Units'),

                        TextEntry::make('max_stock_level')
                            ->label('Maximum Stock Level')
                            ->placeholder('Unlimited')
                            ->suffix(' Units'),

                        TextEntry::make('unit_cost')
                            ->label('Unit Cost')
                            ->money(config('ims.finance.currency')),

                        TextEntry::make('bin_location')
                            ->label('Bin Location')
                            ->placeholder('Not Assigned'),

                        TextEntry::make('aisle')
                            ->label('Aisle')
                            ->placeholder('Not Assigned'),
                    ])->inlineLabel(),

                Section::make('Additional Metadata')
                    ->description('Extra stock and operational metadata.')
                    ->icon('heroicon-o-circle-stack')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('metadata')
                            ->label('Metadata')
                            ->columnSpanFull(),
                    ]),

                Section::make('Recent Transactions')
                    ->description('Latest stock movement and inventory activity.')
                    ->icon('heroicon-o-arrows-right-left')
                    ->collapsible()
                    ->schema([
                        EmptyState::make('No transactions yet')
                        ->description('Get started by creating a new transaction.')
                        ->icon(Icons::REFRESH)
                        ->visible(fn ($record) =>  $record->transactions->isEmpty()),
                        RepeatableEntry::make('transactions')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('Transaction Date'),
                                TableColumn::make('Transaction Type'),
                                TableColumn::make('Quantity'),
                                TableColumn::make('Reason'),
                            ])
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Transaction Date')
                                    ->dateTime()
                                    ->since()
                                    ->icon('heroicon-o-calendar'),

                                TextEntry::make('transaction_type')
                                    ->label('Transaction Type')
                                    ->badge(),

                                TextEntry::make('quantity')
                                    ->label('Quantity')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix(' Units'),

                                TextEntry::make('reason')
                                    ->label('Reason')
                                    ->placeholder('No reason provided')
                                    ->limit(50),
                            ])
                            ->columnSpanFull(),

                    ])->columnSpanFull(),
            ]);
    }
}
