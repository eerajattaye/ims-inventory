<?php

namespace App\Filament\Resources\Core\AssetComponents\Schemas;

use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;

class AssetComponentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Component Overview')
                    ->description('Core hardware component details and operational state.')
                    ->icon('heroicon-o-cpu-chip')
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('asset.name')
                            ->label('Parent Asset')
                            ->placeholder('No Asset Linked'),
                        TextEntry::make('componentType.name')
                            ->label('Component Type')
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-squares-2x2'),
                        TextEntry::make('name')
                            ->label('Component Name')
                            ->weight('semibold'),
                        TextEntry::make('componentType.name')
                            ->label('Category')
                            ->color('gray')
                            ->placeholder('N/A'),
                        TextEntry::make('status')
                            ->label('Operational Status')
                            ->badge(),
                    ]),

                Section::make('Hardware Information')
                    ->description('Manufacturer details, identifiers, and hardware specifications.')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('manufacturer')
                            ->label('Manufacturer')
                            ->placeholder('N/A'),
                        TextEntry::make('model')
                            ->label('Model')
                            ->placeholder('N/A'),
                        TextEntry::make('serial_number')
                            ->label('Serial Number')
                            ->copyable()
                            ->copyMessage('Copied!')
                            ->copyMessageDuration(1500)
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-identification')
                            ->placeholder('N/A'),
                        TextEntry::make('part_number')
                            ->label('Part Number')
                            ->badge()
                            ->color('gray')
                            ->placeholder('N/A'),
                        TextEntry::make('capacity')
                            ->label('Capacity')
                            ->state(function ($record) {
                                if (!$record->capacity) {
                                    return 'N/A';
                                }
                                return $record->capacity .
                                    ($record->capacity_unit
                                        ? " {$record->capacity_unit}"
                                        : '');
                            })
                            ->badge()
                            ->color('success')
                            ->icon('heroicon-o-circle-stack'),
                    ]),

                Section::make('Physical Placement')
                    ->description('Rack, bay, and physical slot positioning details.')
                    ->icon('heroicon-o-server-stack')
                    ->schema([
                        TextEntry::make('slot_position')
                            ->label('Slot Position')
                            ->badge()
                            ->color('primary')
                            ->placeholder('N/A'),
                        TextEntry::make('bay')
                            ->label('Bay / Slot')
                            ->badge()
                            ->color('gray')
                            ->placeholder('N/A'),
                    ])->columns(2),


                Section::make('Installation & Warranty')
                    ->description('Deployment and warranty lifecycle information.')
                    ->icon('heroicon-o-calendar-days')
                    ->schema([
                        TextEntry::make('install_date')
                            ->label('Installation Date')
                            ->date(),
                        TextEntry::make('warranty_end_date')
                            ->label('Warranty Expiry')
                            ->date()
                            ->color(
                                fn($state) => $state && now()->gt($state)
                                ? 'danger'
                                : 'success'
                            ),
                    ])->columns(2),

                Section::make('Technical Specifications')
                    ->description('Detailed component specifications and operational attributes.')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('specifications')
                            ->label('Specifications')
                            ->columnSpanFull(),
                    ]),

                Section::make('Metadata')
                    ->description('Additional metadata and custom operational information.')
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
