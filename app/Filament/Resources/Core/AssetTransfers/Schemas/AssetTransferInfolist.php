<?php

namespace App\Filament\Resources\Core\AssetTransfers\Schemas;

use App\Enums\Icons;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetTransferInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transfer Overview')
                    ->description('Asset movement and transfer routing information.')
                    ->icon(Icons::TRANSFER)
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('asset.name')
                            ->label('Asset')
                            ->weight('semibold')
                            ->placeholder('No Asset'),
                        TextEntry::make('asset.asset_tag')
                            ->label('Asset Tag')
                            ->copyable()
                            ->badge()
                            ->color('info')
                            ->placeholder('N/A')
                            ->icon(Icons::QR_CODE),
                        TextEntry::make('fromLocation.name')
                            ->label('From Location')
                            ->icon(Icons::LOCATION)
                            ->badge()
                            ->color('danger')
                            ->placeholder('Unknown'),
                        TextEntry::make('toLocation.name')
                            ->label('Destination Location')
                            ->icon(Icons::LOCATION)
                            ->badge()
                            ->color('success')
                            ->placeholder('Unknown'),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('reason')
                            ->columnSpanFull()
                            ->markdown()
                            ->placeholder('No transfer reason provided.'),
                    ]),

                Section::make('Shipping & Logistics')
                    ->description('Courier, delivery timeline, and shipment tracking.')
                    ->icon(Icons::TRUCK)
                    ->schema([
                        TextEntry::make('tracking_number')
                            ->label('Tracking Number')
                            ->copyable()
                            ->badge()
                            ->color('primary')
                            ->placeholder('Not Available'),
                        TextEntry::make('carrier')
                            ->label('Carrier / Courier')
                            ->icon('heroicon-o-building-office-2')
                            ->placeholder('Internal Transfer'),
                        TextEntry::make('transfer_cost')
                            ->money(config('ims.finance.currency'))
                            ->label('Transfer Cost')
                            ->icon('heroicon-o-currency-dollar')
                            ->placeholder(config('ims.finance.currency').'0.00'),
                        TextEntry::make('expected_delivery_date')
                            ->date()
                            ->label('Expected Delivery')
                            ->icon('heroicon-o-calendar-days')
                            ->placeholder('-'),
                        TextEntry::make('actual_delivery_date')
                            ->date()
                            ->label('Actual Delivery')
                            ->color(fn ($state) => filled($state)
                                ? 'success'
                                : 'warning')
                            ->placeholder('Pending Delivery')
                            ->icon('heroicon-o-check-badge'),
                        TextEntry::make('delivery_status')
                            ->label('Delivery Status')
                            ->state(function ($record) {
                                if ($record->actual_delivery_date) {
                                    return 'Delivered';
                                }
                                if (
                                    $record->expected_delivery_date &&
                                    now()->gt($record->expected_delivery_date)
                                ) {
                                    return 'Delayed';
                                }

                                return 'In Transit';
                            })
                            ->badge()
                            ->color(fn ($state) => match ($state) {
                                'Delivered' => 'success',
                                'Delayed' => 'danger',
                                'In Transit' => 'warning',
                                default => 'gray',
                            }),
                    ])->inlineLabel(),

                Section::make('Chain of Custody')
                    ->description('Transfer audit trail and handling history.')
                    ->icon(Icons::SHIELDCHECK)
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('chain_of_custody')
                            ->hiddenLabel()
                            ->table([
                                RepeatableEntry\TableColumn::make('Time'),
                                RepeatableEntry\TableColumn::make('Action'),
                                RepeatableEntry\TableColumn::make('Username'),
                                RepeatableEntry\TableColumn::make('Notes'),
                            ])->schema([
                                TextEntry::make('timestamp')->dateTime(config('ims.dateTimeFormat')),
                                TextEntry::make('action')->badge(),
                                TextEntry::make('user_name'),
                                TextEntry::make('notes'),
                            ]),
                    ]),
            ]);
    }
}
