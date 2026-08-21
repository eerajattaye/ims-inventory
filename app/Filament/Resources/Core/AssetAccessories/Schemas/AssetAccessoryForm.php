<?php

namespace App\Filament\Resources\Core\AssetAccessories\Schemas;

use App\Enums\Icons;
use App\Enums\V1\AssetAccessoryStatus;
use Filament\Actions\Action;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class AssetAccessoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // ACCESSORY OVERVIEW
                        // ═════════════════════════════════════════════════════
                        Section::make('Accessory Overview')
                            ->description(
                                'Core accessory information and attachment status.',
                            )
                            ->icon('heroicon-o-paper-clip')
                            ->compact()
                            ->schema([
                                // ── Parent Asset ──
                                Select::make('asset_id')
                                    ->label('Parent Asset')
                                    ->relationship(
                                        name: 'asset',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query
                                            ->where('is_active', true)
                                            ->orderBy('name'),
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->prefixIcon('heroicon-o-server')
                                    ->native(false)
                                    ->placeholder('Select parent asset...')
                                    ->helperText(
                                        'The asset this accessory is assigned to.',
                                    ),

                                // ── Accessory Name ──
                                TextInput::make('name')
                                    ->label('Accessory Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-pencil')
                                    ->placeholder('USB-C Docking Station')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (
                                        Set $set,
                                        Get $get,
                                        $state,
                                    ) {
                                        // Auto-extract manufacturer from name if empty
                                        if (
                                            blank($get('manufacturer')) &&
                                            filled($state)
                                        ) {
                                            $brands = [
                                                'Dell',
                                                'HP',
                                                'Apple',
                                                'Lenovo',
                                                'Microsoft',
                                                'Logitech',
                                                'Anker',
                                                'Belkin',
                                                'Corsair',
                                                'Samsung',
                                            ];
                                            foreach ($brands as $brand) {
                                                if (
                                                    stripos($state, $brand) !==
                                                    false
                                                ) {
                                                    $set(
                                                        'manufacturer',
                                                        $brand,
                                                    );
                                                    break;
                                                }
                                            }
                                        }
                                    })
                                    ->helperText(
                                        'Descriptive name including brand and model.',
                                    ),

                                // ── Accessory Type ──
                                TextInput::make('accessory_type')
                                    ->label('Accessory Type')
                                    ->required()
                                    ->maxLength(50)
                                    ->prefixIcon('heroicon-o-tag')
                                    ->placeholder(
                                        'Cable, Adapter, Bracket, External Drive',
                                    )
                                    ->datalist([
                                        'Cable',
                                        'Adapter',
                                        'Bracket',
                                        'External Drive',
                                        'Docking Station',
                                        'Keyboard',
                                        'Mouse',
                                        'Monitor',
                                        'Webcam',
                                        'Headset',
                                        'Power Supply',
                                        'Battery',
                                        'Case',
                                        'Stand',
                                        'Mount',
                                    ])
                                    ->helperText(
                                        'Category or usage type for grouping and filtering.',
                                    ),

                                // ── Status ──
                                Select::make('status')
                                    ->label('Current Status')
                                    ->options(AssetAccessoryStatus::class)
                                    ->enum(AssetAccessoryStatus::class)
                                    ->default(AssetAccessoryStatus::ATTACHED)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-signal')
                                    ->live()
                                    ->helperText(
                                        'Current attachment or availability state.',
                                    )
                                    ->afterStateUpdated(function (
                                        Set $set,
                                        $state,
                                    ) {
                                        if (
                                            $state ===
                                            AssetAccessoryStatus::DETACHED
                                        ) {
                                            $set('quantity', 0);
                                        } elseif (
                                            $state ===
                                                AssetAccessoryStatus::ATTACHED &&
                                            blank($set('quantity'))
                                        ) {
                                            $set('quantity', 1);
                                        }
                                    }),

                                // ── Quantity ──
                                TextInput::make('quantity')
                                    ->label('Quantity')
                                    ->numeric()
                                    ->integer()
                                    ->required()
                                    ->default(1)
                                    ->minValue(0)
                                    ->suffix('units')
                                    ->prefixIcon('heroicon-o-hashtag')
                                    ->placeholder('1')
                                    ->live(onBlur: true)
                                    ->helperText(
                                        'Number of units. Set to 0 if status is Detached.',
                                    )
                                    ->afterStateUpdated(function (
                                        Set $set,
                                        $state,
                                    ) {
                                        if (intval($state) <= 0) {
                                            $set(
                                                'status',
                                                AssetAccessoryStatus::DETACHED,
                                            );
                                        }
                                    }),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // SPECIFICATIONS & OPERATIONAL DATA
                        // ═════════════════════════════════════════════════════
                        Section::make('Specifications & Operational Data')
                            ->description(
                                'Technical specifications and operational metadata.',
                            )
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->compact()
                            ->collapsible()
                            ->schema([
                                KeyValue::make('specifications')
                                    ->label('Technical Specifications')
                                    ->keyLabel('Specification')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('Interface')
                                    ->valuePlaceholder('USB-C 3.2 Gen 2')
                                    ->addActionLabel('Add Specification')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText(
                                        'Technical details like interface, dimensions, color, material, etc.',
                                    ),
                            ]),
                    ])
                    ->columnSpan(8),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // MANUFACTURER & IDENTIFICATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Manufacturer & Identification')
                            ->description(
                                'Vendor and hardware identification details.',
                            )
                            ->icon('heroicon-o-building-office')
                            ->compact()
                            ->schema([
                                // ── Manufacturer ──
                                TextInput::make('manufacturer')
                                    ->label('Manufacturer')
                                    ->maxLength(100)
                                    ->placeholder('Dell')
                                    ->prefixIcon('heroicon-o-building-office')
                                    ->datalist([
                                        'Dell',
                                        'HP',
                                        'Apple',
                                        'Lenovo',
                                        'Microsoft',
                                        'Logitech',
                                        'Anker',
                                        'Belkin',
                                        'Corsair',
                                        'Samsung',
                                        'Sony',
                                        'Jabra',
                                        'HyperX',
                                        'Razer',
                                        'SteelSeries',
                                    ])
                                    ->helperText('Brand or manufacturer name.'),

                                // ── Model ──
                                TextInput::make('model')
                                    ->label('Model')
                                    ->maxLength(100)
                                    ->placeholder('WD19 Dock')
                                    ->prefixIcon('heroicon-o-cube')
                                    ->helperText(
                                        'Product model or series name.',
                                    ),

                                // ── Serial Number ──
                                TextInput::make('serial_number')
                                    ->label('Serial Number')
                                    ->maxLength(100)
                                    ->placeholder('SN-XXXX-XXXX')
                                    ->prefixIcon('heroicon-o-finger-print')
                                    ->unique(ignoreRecord: true)
                                    ->autocomplete(false)
                                    ->helperText(
                                        'Unique serial number for warranty and tracking.',
                                    ),

                                // ── Part Number ──
                                TextInput::make('part_number')
                                    ->label('Part Number')
                                    ->maxLength(100)
                                    ->placeholder('PN-XXXX')
                                    ->prefixIcon('heroicon-o-document-text')
                                    ->helperText(
                                        'Manufacturer part number (MPN).',
                                    ),
                            ])
                            ->inlineLabel()
                            ->columns(1),

                        // ═════════════════════════════════════════════════════
                        // METADATA
                        // ═════════════════════════════════════════════════════
                        Section::make('Metadata')
                            ->description(
                                'Additional operational and tracking metadata.',
                            )
                            ->icon('heroicon-o-circle-stack')
                            ->compact()
                            ->collapsible()
                            ->schema([
                                KeyValue::make('metadata')
                                    ->hiddenLabel()
                                    ->keyLabel('Key')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('e.g., purchase_order')
                                    ->valuePlaceholder('e.g., PO-2026-001')
                                    ->addActionLabel('Add Metadata')
                                    ->reorderable()
                                    ->helperText(
                                        'Custom key-value pairs for extensibility.',
                                    ),
                            ]),
                    ])
                    ->columnSpan(4),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Accessory Overview')
                //                            ->description('Core accessory information and attachment status.')
                //                            ->icon('heroicon-o-paper-clip')
                //                            ->schema([
                //                                Select::make('asset_id')
                //                                    ->label('Parent Asset')
                //                                    ->relationship('asset', 'name')
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->native(false),
                //                                TextInput::make('name')
                //                                    ->label('Accessory Name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->placeholder('USB-C Docking Station'),
                //                                TextInput::make('accessory_type')
                //                                    ->label('Accessory Type')
                //                                    ->required()
                //                                    ->maxLength(50)
                //                                    ->placeholder('Cable, Adapter, Bracket, External Drive')
                //                                    ->helperText('Define the accessory category or usage'),
                //                                Select::make('status')
                //                                    ->label('Status')
                //                                    ->options(AssetAccessoryStatus::class)
                //                                    ->enum(AssetAccessoryStatus::class)
                //                                    ->default(AssetAccessoryStatus::ATTACHED)
                //                                    ->required()
                //                                    ->native(false),
                //                                TextInput::make('quantity')
                //                                    ->label('Quantity')
                //                                    ->numeric()
                //                                    ->required()
                //                                    ->default(1)
                //                                    ->minValue(1)
                //                                    ->suffix('Units'),
                //                            ])->columns(2),
                //
                //                        Section::make('Specifications & Operational Data')
                //                            ->description('Technical specifications and operational metadata.')
                //                            ->icon('heroicon-o-adjustments-horizontal')
                //                            ->schema([
                //                                KeyValue::make('specifications')
                //                                    ->hiddenLabel()
                //                                    ->keyLabel('Specification')
                //                                    ->valueLabel('Value')
                //                                    ->addActionLabel('Add Specification')
                //                                    ->columnSpanFull()
                //                                    ->addAction(fn(Action $action) => $action->button()->icon(Icons::CREATE))
                //                                    ->deleteAction(fn(Action $action) => $action->icon(Icons::DELETE)->tooltip('Remove Specification')),
                //                            ]),
                //                    ])
                //                    ->columnSpan(8),
                //
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Manufacturer & Identification')
                //                            ->description('Vendor and hardware identification details.')
                //                            ->icon('heroicon-o-building-office')
                //                            ->schema([
                //                                TextInput::make('manufacturer')
                //                                    ->placeholder('Dell'),
                //                                TextInput::make('model')
                //                                    ->placeholder('WD19 Dock'),
                //                                TextInput::make('serial_number')
                //                                    ->placeholder('SN-XXXX-XXXX'),
                //                                TextInput::make('part_number')
                //                                    ->placeholder('PN-XXXX'),
                //                            ])->inlineLabel(),
                //
                //                        Section::make('Metadata')
                //                            ->description('Additional operational and tracking metadata.')
                //                            ->icon('heroicon-o-circle-stack')
                //                            ->collapsible()
                //                            ->collapsed()
                //                            ->schema([
                //                                KeyValue::make('metadata')
                //                                    ->label('Metadata'),
                //                            ]),
                //                    ])
                //                    ->columnSpan(4),
            ])
            ->columns(12);
    }
}
