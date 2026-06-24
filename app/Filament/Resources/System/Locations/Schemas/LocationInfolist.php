<?php

namespace App\Filament\Resources\System\Locations\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class LocationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Location Overview')
                            ->description('General information and hierarchy details.')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Location Name')
                                    ->size(TextSize::Large)
                                    ->weight('bold')
                                    ->inlineLabel(),
                                TextEntry::make('code')
                                    ->label('Location Code')
                                    ->badge()
                                    ->color('gray')
                                    ->inlineLabel(),
                                TextEntry::make('type')
                                    ->badge()
                                    ->inlineLabel(),
                                TextEntry::make('parentLocation.name')
                                    ->label('Parent Location')
                                    ->placeholder('No Parent Location')
                                    ->icon('heroicon-o-arrow-up-circle')
                                    ->inlineLabel(),
                                IconEntry::make('is_active')
                                    ->label('Status')
                                    ->boolean()
                                    ->inlineLabel(),
                            ]),
                        Section::make('Address Information')
                            ->description('Physical location and postal information.')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                TextEntry::make('address_line_1')
                                    ->placeholder('Not Provided')
                                    ->inlineLabel(),
                                TextEntry::make('address_line_2')
                                    ->placeholder('Not Provided')
                                    ->inlineLabel(),
                                TextEntry::make('city')
                                    ->icon('heroicon-o-building-office')
                                    ->inlineLabel(),
                                TextEntry::make('state')
                                    ->label('Province / State')
                                    ->inlineLabel(),
                                TextEntry::make('postal_code')
                                    ->label('Postal Code')
                                    ->inlineLabel(),
                                TextEntry::make('country')
                                    ->badge()
                                    ->color('info')
                                    ->inlineLabel(),
                            ]),
                    ]),
                Group::make()
                    ->schema([
                        Section::make('Geolocation')
                            ->description('GPS coordinates for mapping and tracking.')
                            ->icon('heroicon-o-globe-alt')
                            ->collapsible()
                            ->schema([
                                TextEntry::make('latitude')
                                    ->copyable()
                                    ->icon('heroicon-o-map')
                                    ->inlineLabel(),
                                TextEntry::make('longitude')
                                    ->copyable()
                                    ->icon('heroicon-o-map')
                                    ->inlineLabel(),
                            ]),
                        Section::make('Contact Information')
                            ->description('Operational and support contact details.')
                            ->icon('heroicon-o-phone')
                            ->collapsible()
                            ->schema([
                                KeyValueEntry::make('contact_info')
                                    ->columnSpanFull()
                                    ->hiddenLabel(),
                            ]),
                        Section::make('Additional Metadata')
                            ->description('Extra system metadata and configuration.')
                            ->icon('heroicon-o-circle-stack')
                            ->collapsible()
                            ->schema([
                                KeyValueEntry::make('metadata')
                                    ->columnSpanFull()
                                    ->hiddenLabel(),
                            ]),
                        Section::make('Child Locations')
                            ->description('Sub-locations linked to this location.')
                            ->icon('heroicon-o-squares-2x2')
                            ->collapsible()
                            ->schema([
                                RepeatableEntry::make('children')
                                    ->hiddenLabel()
                                    ->contained(true)
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Name'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                    ])
                                    ->schema([
                                        TextEntry::make('name')
                                            ->weight('bold')
                                            ->icon('heroicon-o-building-office'),
                                        TextEntry::make('type')
                                            ->badge(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
