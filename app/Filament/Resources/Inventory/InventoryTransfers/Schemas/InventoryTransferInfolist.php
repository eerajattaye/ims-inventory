<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InventoryTransferInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transfer Overview')
                    ->description('Warehouse transfer details and current transfer status.')
                    ->icon('heroicon-o-arrows-right-left')
                    ->schema([
                        TextEntry::make('assetType.name')
                            ->label('Asset Type')
                            ->badge(),

                        TextEntry::make('quantity')
                            ->numeric()
                            ->suffix(' Units'),

                        TextEntry::make('status')
                            ->badge(),

                        TextEntry::make('reason')
                            ->markdown()
                            ->columnSpanFull(),
                    ])->inlineLabel(),
                Section::make('Reconciliation Information')
                    ->schema([
                        TextEntry::make('received_quantity')
                            ->label('Received Quantity')
                            ->default(fn ($record) => $record->received_quantity ?? $record->quantity),
                        IconEntry::make('is_reconciled')
                            ->label('Reconciled')
                            ->boolean(),
                        TextEntry::make('reconciled_at')
                            ->dateTime(),
                        TextEntry::make('reconciledBy.name')
                            ->label('Reconciled By'),
                        TextEntry::make('reconciliation_notes'),
                    ])
                    ->inlineLabel()
                    ->collapsible()
                    ->visible(fn ($record) => $record->isCompleted()),

                Section::make('Warehouse Routing')
                    ->description('Source and destination warehouse information.')
                    ->icon('heroicon-o-building-storefront')
                    ->schema([
                        TextEntry::make('fromWarehouse.name')
                            ->label('Source Warehouse')
                            ->icon('heroicon-o-arrow-up-circle'),

                        TextEntry::make('toWarehouse.name')
                            ->label('Destination Warehouse')
                            ->icon('heroicon-o-arrow-down-circle'),
                    ])
                    ->columns(2),

                Section::make('Shipping & Logistics')
                    ->description('Shipment tracking and transportation details.')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        TextEntry::make('carrier')
                            ->placeholder('N/A'),

                        TextEntry::make('tracking_number')
                            ->label('Tracking Number')
                            ->copyable()
                            ->placeholder('N/A'),

                        TextEntry::make('transfer_cost')
                            ->money('AFN')
                            ->placeholder('0.00'),

                        TextEntry::make('expected_delivery_date')
                            ->date(),

                        TextEntry::make('actual_delivery_date')
                            ->date(),

                        TextEntry::make('metadata.transport_method')
                            ->label('Transport Method')
                            ->placeholder('N/A'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Approval Workflow')
                    ->description('Approval, request, and receiving workflow.')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        TextEntry::make('requestedBy.name')
                            ->label('Requested By'),

                        TextEntry::make('requested_at')
                            ->label('Requested At')
                            ->dateTime(),

                        TextEntry::make('approvedBy.name')
                            ->label('Approved By')
                            ->placeholder('Pending Approval'),

                        TextEntry::make('approved_at')
                            ->label('Approved At')
                            ->dateTime(),

                        TextEntry::make('receivedBy.name')
                            ->label('Received By')
                            ->placeholder('Not Received'),

                        TextEntry::make('received_at')
                            ->label('Received At')
                            ->dateTime(),
                    ])
                    ->columns(2),

                Section::make('Additional Notes')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('notes')
                            ->markdown()
                            ->columnSpanFull()
                            ->placeholder('No additional notes provided.'),
                    ])
                    ->collapsible(),

                Section::make('Metadata')
                    ->icon('heroicon-o-circle-stack')
                    ->schema([
                        KeyValueEntry::make('metadata')
                            ->hiddenLabel(),
                    ])
                    ->collapsible(),
            ]);
    }
}
