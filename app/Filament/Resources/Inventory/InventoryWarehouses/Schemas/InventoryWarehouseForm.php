<?php

namespace App\Filament\Resources\Inventory\InventoryWarehouses\Schemas;

use App\Enums\V1\InventoryWarehouseType;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class InventoryWarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Warehouse Information')
                            ->description('Core warehouse details and operational classification.')
                            ->icon('heroicon-o-building-office-2')
                            ->compact()
                            ->schema([
                                // ── Warehouse Name ──
                                TextInput::make('name')
                                    ->label('Warehouse Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-building-library')
                                    ->placeholder('Central Inventory Warehouse')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (blank($get('code')) && filled($state)) {
                                            $slug = Str::slug($state, '-');
                                            $set('code', Str::upper(Str::limit($slug, 50, '')));
                                        }
                                    })
                                    ->helperText('Full display name for this warehouse.'),

                                // ── Warehouse Code ──
                                TextInput::make('code')
                                    ->label('Warehouse Code')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50)
                                    ->prefixIcon('heroicon-o-hashtag')
                                    ->placeholder('WH-KBL-001')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (blank($get('name')) && filled($state)) {
                                            $set('name', Str::headline($state));
                                        }
                                    })
                                    ->helperText('Unique short code. Auto-generates name if left empty first.')
                                    ->hint(fn($state): string => is_string($state) ? strlen($state) . '/50' : '0/50'),

                                // ── Warehouse Type ──
                                Select::make('type')
                                    ->label('Warehouse Type')
                                    ->options(InventoryWarehouseType::class)
                                    ->enum(InventoryWarehouseType::class)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-tag')
                                    ->placeholder('Select type...')
                                    ->helperText('Determines operational rules and available features.'),

                                // ── Linked Location ──
                                Select::make('location_id')
                                    ->label('Linked Location')
                                    ->relationship(
                                        name: 'location',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn($query) => $query->where('is_active', true)->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-map-pin')
                                    ->placeholder('Select location...')
                                    ->helperText('Physical location this warehouse operates from.'),

                                // ── Active Toggle ──
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->inline(false)
                                    ->onIcon('heroicon-o-check-circle')
                                    ->offIcon('heroicon-o-x-circle')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->helperText('Inactive warehouses are hidden from inventory operations.')
                                    ->hint(fn(Get $get): string => $get('is_active') ? 'Visible in operations' : 'Hidden from operations'),
                            ]),
                    ]),

                Group::make()
                    ->schema([
                        Section::make('Address Information')
                            ->description('Warehouse physical and mailing address.')
                            ->icon('heroicon-o-map')
                            ->compact()
                            ->collapsible()
                            ->collapsed(fn($operation) => $operation === 'edit')
                            ->schema([
                                KeyValue::make('address')
                                    ->label('Address Fields')
                                    ->keyLabel('Field')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('e.g., street')
                                    ->valuePlaceholder('e.g., 123 Main St')
                                    ->addActionLabel('Add Address Field')
                                    ->reorderable()
                                    ->default([
                                        'street' => '',
                                        'city' => '',
                                        'state' => '',
                                        'postal_code' => '',
                                        'country' => '',
                                    ])
                                    ->columnSpanFull()
                                    ->helperText('Standard address components. Add custom fields as needed.'),
                            ]),

                        Section::make('Contact Information')
                            ->description('Operational and warehouse communication details.')
                            ->icon('heroicon-o-phone')
                            ->compact()
                            ->collapsible()
                            ->collapsed(fn($operation) => $operation === 'edit')
                            ->schema([
                                KeyValue::make('contact_info')
                                    ->label('Contact Details')
                                    ->keyLabel('Contact Type')
                                    ->valueLabel('Details')
                                    ->keyPlaceholder('e.g., phone')
                                    ->valuePlaceholder('e.g., +93 70 123 4567')
                                    ->addActionLabel('Add Contact')
                                    ->reorderable()
                                    ->default([
                                        'phone' => '',
                                        'email' => '',
                                    ])
                                    ->columnSpanFull()
                                    ->helperText('Primary contact methods for this warehouse.'),
                            ]),
                    ]),
//                Group::make()
//                    ->schema([
//                    Section::make('Warehouse Information')
//                        ->description('Core warehouse details and operational classification.')
//                        ->icon('heroicon-o-building-office-2')
//                        ->compact()
//                        ->schema([
//                            TextInput::make('name')
//                                ->label('Warehouse Name')
//                                ->required()
//                                ->maxLength(255)
//                                ->placeholder('Central Inventory Warehouse'),
//
//                            TextInput::make('code')
//                                ->label('Warehouse Code')
//                                ->required()
//                                ->unique(ignoreRecord: true)
//                                ->maxLength(50)
//                                ->placeholder('WH-KBL-001'),
//
//                            Select::make('type')
//                                ->label('Warehouse Type')
//                                ->options(InventoryWarehouseType::class)
//                                ->enum(InventoryWarehouseType::class)
//                                ->required()
//                                ->native(false)
//                                ->searchable(),
//
//                            Select::make('location_id')
//                                ->relationship('location', 'name')
//                                ->label('Linked Location')
//                                ->required()
//                                ->searchable()
//                                ->preload()
//                                ->native(false)
//                                ->placeholder('Select Warehouse Location'),
//
//                            Toggle::make('is_active')
//                                ->label('Active')
//                                ->helperText('Inactive warehouses will not appear in inventory operations.')
//                                ->default(true)
//                                ->inline(false),
//                        ]),
//
//                ]),
//                Group::make()
//                    ->schema([
//                        Section::make('Address Information')
//                            ->description('Warehouse physical and mailing address.')
//                            ->icon('heroicon-o-map-pin')
//                            ->collapsible()
//                            ->compact()
//                            ->schema([
//
//                                KeyValue::make('address')
//                                    ->keyLabel('Field')
//                                    ->valueLabel('Value')
//                                    ->addActionLabel('Add Address Field')
//                                    ->reorderable()
//                                    ->default([
//                                        'street' => '',
//                                        'city' => '',
//                                        'state' => '',
//                                        'postal_code' => '',
//                                        'country' => '',
//                                    ])
//                                    ->columnSpanFull(),
//
//                            ]),
//
//                        Section::make('Contact Information')
//                            ->description('Operational and warehouse communication details.')
//                            ->icon('heroicon-o-phone')
//                            ->collapsible()
//                            ->compact()
//                            ->schema([
//                                KeyValue::make('contact_info')
//                                    ->keyLabel('Contact Type')
//                                    ->valueLabel('Details')
//                                    ->addActionLabel('Add Contact')
//                                    ->reorderable()
//                                    ->default([
//                                        'phone' => '',
//                                        'email' => '',
//                                    ])
//                                    ->columnSpanFull(),
//                            ]),
//                    ]),
            ]);
    }
}
