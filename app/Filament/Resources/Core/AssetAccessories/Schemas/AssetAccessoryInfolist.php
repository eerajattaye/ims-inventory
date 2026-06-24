<?php

namespace App\Filament\Resources\Core\AssetAccessories\Schemas;

use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;

class AssetAccessoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Accessory Overview')
                    ->description('Core accessory information and operational attachment status.')
                    ->icon('heroicon-o-paper-clip')
                    ->schema([
                        TextEntry::make('asset.name')
                            ->label('Parent Asset')
                            ->placeholder('No Asset Assigned'),
                        TextEntry::make('name')
                            ->label('Accessory Name')
                            ->weight('semibold'),
                        TextEntry::make('accessory_type')
                            ->label('Accessory Type')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge(),
                        TextEntry::make('quantity')
                            ->label('Quantity')
                            ->badge()
                            ->color('primary')
                            ->suffix(' Units'),
                    ])
                    ->inlineLabel(),

                Section::make('Manufacturer & Identification')
                    ->description('Manufacturer details and hardware identifiers.')
                    ->icon('heroicon-o-building-office')
                    ->schema([
                        TextEntry::make('manufacturer')
                            ->label('Manufacturer')
                            ->placeholder('N/A')
                            ->icon('heroicon-o-building-office-2'),
                        TextEntry::make('model')
                            ->label('Model')
                            ->badge()
                            ->color('gray')
                            ->placeholder('N/A'),
                        TextEntry::make('serial_number')
                            ->label('Serial Number')
                            ->copyable()
                            ->copyMessage('Serial number copied')
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-identification')
                            ->placeholder('N/A'),
                        TextEntry::make('part_number')
                            ->label('Part Number')
                            ->badge()
                            ->color('gray')
                            ->placeholder('N/A'),
                    ])->inlineLabel(),

                Section::make('Technical Specifications')
                    ->description('Detailed accessory specifications and operational attributes.')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('specifications')
                            ->label('Specifications')
                            ->columnSpanFull(),
                    ]),

                Section::make('Metadata')
                    ->description('Additional metadata and operational information.')
                    ->icon('heroicon-o-circle-stack')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('metadata')
                            ->label('Metadata')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
