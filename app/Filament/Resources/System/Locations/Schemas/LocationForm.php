<?php

namespace App\Filament\Resources\System\Locations\Schemas;

use App\Enums\Icons;
use App\Enums\V1\LocationType;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Basic Information')
                        ->description('Core details and hierarchy configuration for this location.')
                        ->icon('heroicon-o-building-office-2')
                        ->compact()
                        ->schema([
                            // ── Location Name ──
                            TextInput::make('name')
                                ->label('Location Name')
                                ->required()
                                ->maxLength(255)
                                ->prefixIcon('heroicon-o-map-pin')
                                ->placeholder('Kabul Regional Office')
                                ->autocomplete(false)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                    if (blank($get('code')) && filled($state)) {
                                        $parts = collect(explode(' ', $state))
                                            ->map(fn($word) => Str::upper(Str::substr($word, 0, 1)))
                                            ->implode('');
                                        $set('code', Str::limit($parts . '-' . now()->format('Y') . '-001', 50, ''));
                                    }
                                })
                                ->helperText('Full display name for this location.'),

                            // ── Location Code ──
                            TextInput::make('code')
                                ->label('Location Code')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(50)
                                ->prefixIcon('heroicon-o-hashtag')
                                ->placeholder('KBL-RO-001')
                                ->autocomplete(false)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                    if (blank($get('name')) && filled($state)) {
                                        $set('name', Str::headline(str_replace(['-', '_'], ' ', $state)));
                                    }
                                })
                                ->helperText('Unique short code. Auto-generates name if left empty first.')
                                ->hint(fn($state): string => is_string($state) ? strlen($state) . '/50' : '0/50'),

                            // ── Location Type ──
                            Select::make('type')
                                ->label('Location Type')
                                ->options(LocationType::class)
                                ->enum(LocationType::class)
                                ->default(LocationType::REGIONAL_OFFICE)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-tag')
                                ->placeholder('Select type...')
                                ->helperText('Determines operational rules and available features.'),

                            // ── Parent Location ──
                            Select::make('parent_location_id')
                                ->label('Parent Location')
                                ->relationship(
                                    name: 'parentLocation',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn($query, Get $get) => $query
                                        ->where('is_active', true)
                                        ->when($get('id'), fn($q, $id) => $q->where('id', '!=', $id))
                                        ->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-arrow-up-circle')
                                ->placeholder('Top-level location (no parent)')
                                ->helperText('Leave empty for a top-level location.'),

                            // ── Active Toggle ──
                            Toggle::make('is_active')
                                ->label('Active')
                                ->default(true)
                                ->inline(false)
                                ->onIcon('heroicon-o-check-circle')
                                ->offIcon('heroicon-o-x-circle')
                                ->onColor('success')
                                ->offColor('danger')
                                ->helperText('Inactive locations are hidden from assignments and operations.')
                                ->hint(fn(Get $get): string => $get('is_active') ? 'Visible in operations' : 'Hidden from operations'),
                        ]),

                    Section::make('Address Information')
                        ->description('Physical address and regional details.')
                        ->icon('heroicon-o-map')
                        ->compact()
                        ->schema([
                            // ── Address Line 1 ──
                            TextInput::make('address_line_1')
                                ->label('Address Line 1')
                                ->maxLength(255)
                                ->prefixIcon('heroicon-o-home')
                                ->placeholder('Street, Building, Area')
                                ->autocomplete(false)
                                ->helperText('Primary street address.'),

                            // ── Address Line 2 ──
                            TextInput::make('address_line_2')
                                ->label('Address Line 2')
                                ->maxLength(255)
                                ->prefixIcon('heroicon-o-home')
                                ->placeholder('Apartment, Suite, Floor, PO Box...')
                                ->autocomplete(false)
                                ->helperText('Secondary address details (optional).'),

                            Grid::make(2)
                                ->schema([
                                    // ── City ──
                                    TextInput::make('city')
                                        ->label('City')
                                        ->maxLength(100)
                                        ->prefixIcon('heroicon-o-building-office')
                                        ->placeholder('Kabul')
                                        ->autocomplete(false)
                                        ->helperText('City or district name.'),

                                    // ── Province / State ──
                                    TextInput::make('state')
                                        ->label('Province / State')
                                        ->maxLength(100)
                                        ->prefixIcon('heroicon-o-map')
                                        ->placeholder('Kabul')
                                        ->autocomplete(false)
                                        ->helperText('Province, state, or region.'),

                                    // ── Postal Code ──
                                    TextInput::make('postal_code')
                                        ->label('Postal Code')
                                        ->maxLength(20)
                                        ->prefixIcon('heroicon-o-envelope')
                                        ->placeholder('1001')
                                        ->autocomplete(false)
                                        ->helperText('ZIP or postal code.'),

                                    // ── Country ──
                                    TextInput::make('country')
                                        ->label('Country Code')
                                        ->default('AFG')
                                        ->maxLength(3)
                                        ->prefixIcon('heroicon-o-globe-alt')
                                        ->placeholder('AFG')
                                        ->datalist(['AFG', 'USA', 'GBR', 'DEU', 'FRA', 'IND', 'PAK', 'UAE'])
                                        ->helperText('ISO 3166-1 alpha-3 country code (3 letters).'),
                                ]),
                        ]),
                ]),

                Group::make([
                    Section::make('Geolocation')
                        ->description('GPS coordinates for mapping and tracking.')
                        ->icon('heroicon-o-globe-alt')
                        ->compact()
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            // ── Latitude ──
                            TextInput::make('latitude')
                                ->label('Latitude')
                                ->numeric()
                                ->minValue(-90)
                                ->maxValue(90)
                                ->step(0.00000001)
                                ->prefixIcon('heroicon-o-arrows-up-down')
                                ->placeholder('34.5553494')
                                ->helperText('Decimal degrees. Range: -90 to 90.'),

                            // ── Longitude ──
                            TextInput::make('longitude')
                                ->label('Longitude')
                                ->numeric()
                                ->minValue(-180)
                                ->maxValue(180)
                                ->step(0.00000001)
                                ->prefixIcon(Icons::REFRESH)
                                ->placeholder('69.2074860')
                                ->helperText('Decimal degrees. Range: -180 to 180.'),
                        ])
                        ->columns(2),

                    Section::make('Contact & Metadata')
                        ->description('Store operational contacts and additional metadata.')
                        ->icon('heroicon-o-identification')
                        ->compact()
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            // ── Contact Information ──
                            KeyValue::make('contact_info')
                                ->label('Contact Information')
                                ->keyLabel('Contact Type')
                                ->valueLabel('Details')
                                ->keyPlaceholder('e.g., phone')
                                ->valuePlaceholder('e.g., +93 70 123 4567')
                                ->addActionLabel('Add Contact')
                                ->reorderable()
                                ->columnSpanFull()
                                ->helperText('Phone, email, and other contact methods for this location.'),

                            // ── Additional Metadata ──
                            KeyValue::make('metadata')
                                ->label('Additional Metadata')
                                ->keyLabel('Key')
                                ->valueLabel('Value')
                                ->keyPlaceholder('e.g., timezone')
                                ->valuePlaceholder('e.g., Asia/Kabul')
                                ->addActionLabel('Add Metadata')
                                ->reorderable()
                                ->columnSpanFull()
                                ->helperText('Custom fields for timezone, office hours, access codes, etc.'),
                        ]),
                ]),
//                Group::make([
//                        Section::make('Basic Information')
//                            ->description('Core details and hierarchy configuration for this location.')
//                            ->icon('heroicon-o-building-office-2')
//                            ->schema([
//                                TextInput::make('name')
//                                    ->label('Location Name')
//                                    ->required()
//                                    ->maxLength(255)
//                                    ->placeholder('Kabul Regional Office'),
//                                TextInput::make('code')
//                                    ->label('Location Code')
//                                    ->required()
//                                    ->unique(ignoreRecord: true)
//                                    ->maxLength(50)
//                                    ->placeholder('KBL-RO-001'),
//                                Select::make('type')
//                                    ->label('Location Type')
//                                    ->options(LocationType::class)
//                                    ->enum(LocationType::class)
//                                    ->default(LocationType::REGIONAL_OFFICE)
//                                    ->native(false)
//                                    ->searchable(),
//                                Select::make('parent_location_id')
//                                    ->relationship('parentLocation', 'name')
//                                    ->label('Parent Location')
//                                    ->searchable()
//                                    ->preload()
//                                    ->native(false)
//                                    ->placeholder('Select Parent Location'),
//                                Toggle::make('is_active')
//                                    ->label('Active')
//                                    ->helperText('Inactive locations will not appear in assignments.')
//                                    ->default(true)
//                                    ->inline(false),
//                            ]),
//
//                        Section::make('Address Information')
//                            ->description('Physical address and regional details.')
//                            ->icon(Icons::LOCATION)
//                            ->schema([
//                                FusedGroup::make()
//                                    ->schema([
//                                        TextInput::make('address_line_1')
//                                            ->placeholder('Street, Building, Area'),
//                                        TextInput::make('address_line_2')
//                                            ->placeholder('Additional address details'),
//                                    ])
//                                    ->label('Address'),
//                                Grid::make(2)->schema([
//                                    TextInput::make('city')
//                                        ->placeholder('Kabul'),
//                                    TextInput::make('state')
//                                        ->label('Province / State')
//                                        ->placeholder('Kabul'),
//                                    TextInput::make('postal_code')
//                                        ->label('Postal Code')
//                                        ->placeholder('1001'),
//                                    TextInput::make('country')
//                                        ->default('AFG')
//                                        ->maxLength(3)
//                                        ->placeholder('AFG'),
//                                ]),
//                            ]),
//                    ]),
//                Group::make([
//                        Section::make('Geolocation')
//                            ->description('GPS coordinates for mapping and tracking.')
//                            ->icon('heroicon-o-globe-alt')
//                            ->collapsible()
//                            ->schema([
//                                TextInput::make('latitude')
//                                    ->numeric()
//                                    ->step(0.00000001)
//                                    ->placeholder('34.5553')
//                                    ->helperText('Latitude coordinate'),
//                                TextInput::make('longitude')
//                                    ->numeric()
//                                    ->step(0.00000001)
//                                    ->placeholder('69.2075')
//                                    ->helperText('Longitude coordinate'),
//                            ])
//                            ->columns(2),
//                        Section::make('Contact & Metadata')
//                            ->description('Store operational contacts and additional metadata.')
//                            ->icon('heroicon-o-identification')
//                            ->collapsible()
//                            ->schema([
//                                KeyValue::make('contact_info')
//                                    ->label('Contact Information')
//                                    ->keyLabel('Contact Type')
//                                    ->valueLabel('Details')
//                                    ->keyPlaceholder('Email')
//                                    ->valuePlaceholder('support@company.com')
//                                    ->addActionLabel('Add Contact')
//                                    ->columnSpanFull(),
//                                KeyValue::make('metadata')
//                                    ->label('Additional Metadata')
//                                    ->keyLabel('Key')
//                                    ->valueLabel('Value')
//                                    ->keyPlaceholder('Timezone')
//                                    ->valuePlaceholder('Asia/Kabul')
//                                    ->addActionLabel('Add Metadata')
//                                    ->columnSpanFull(),
//                            ]),
//                    ]),
            ]);
    }
}
