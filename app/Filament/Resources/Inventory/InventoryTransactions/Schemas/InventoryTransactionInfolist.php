<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InventoryTransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction Overview')
                    ->description('Core inventory movement and stock adjustment details.')
                    ->icon('heroicon-o-arrows-right-left')
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Transaction Date')
                            ->dateTime()
                            ->icon('heroicon-o-calendar-days'),
                        TextEntry::make('transaction_type')
                            ->label('Transaction Type')
                            ->badge(),
                        TextEntry::make('quantity')
                            ->label('Transaction Quantity')
                            ->badge()
                            ->color('primary')
                            ->icon('heroicon-o-hashtag'),
                        TextEntry::make('quantity_before')
                            ->label('Stock Before')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('quantity_after')
                            ->label('Stock After')
                            ->badge()
                            ->color('success'),
                        TextEntry::make('reference_number')
                            ->label('Reference Number')
                            ->copyable()
                            ->placeholder('N/A')
                            ->icon('heroicon-o-identification'),
                        TextEntry::make('reason')
                            ->label('Reason')
                            ->placeholder('No reason provided.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Related Entities')
                    ->description('Associated warehouses, assets, users, and operational references.')
                    ->icon('heroicon-o-link')
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('warehouse.name')
                            ->label('Primary Warehouse')
                            ->placeholder('N/A')
                            ->icon('heroicon-o-building-office-2'),
                        TextEntry::make('assetType.name')
                            ->label('Asset Type')
                            ->placeholder('N/A')
                            ->icon('heroicon-o-cube'),
                        TextEntry::make('fromWarehouse.name')
                            ->label('From Warehouse')
                            ->placeholder('N/A')
                            ->icon('heroicon-o-arrow-left-circle'),
                        TextEntry::make('toWarehouse.name')
                            ->label('To Warehouse')
                            ->placeholder('N/A')
                            ->icon('heroicon-o-arrow-right-circle'),
                        TextEntry::make('asset.name')
                            ->label('Linked Asset')
                            ->placeholder('No Asset Linked')
                            ->icon('heroicon-o-computer-desktop'),
                        TextEntry::make('workOrder.work_order_number')
                            ->label('Related Work Order')
                            ->badge()
                            ->placeholder('No Work Order')
                            ->icon('heroicon-o-wrench-screwdriver'),
                        TextEntry::make('performedByUser.name')
                            ->label('Performed By')
                            ->placeholder('System')
                            ->icon('heroicon-o-user'),
                    ]),

                Section::make('Additional Metadata')
                    ->description('Supplementary transaction information and operational payload.')
                    ->icon('heroicon-o-document-text')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('transaction_data')
                            ->label('Transaction Data')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
