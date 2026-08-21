<?php

namespace App\Filament\Resources\Core\AssetTypes\Schemas;

use App\Enums\Icons;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AssetTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // BASIC INFORMATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Basic Information')
                            ->description('Core details and classification for this asset template.')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->compact()
                            ->schema([
                                // ── Category ──
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query->where('is_active', true)
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->prefixIcon('heroicon-o-folder')
                                    ->placeholder('Select a category...')
                                    ->helperText('Only active categories are available.'),

                                // ── Template Code ──
                                TextInput::make('code')
                                    ->label('Template Code')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50)
                                    ->prefixIcon('heroicon-o-hashtag')
                                    ->placeholder('LAPTOP-DELL-001')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        $set('slug', Str::slug($state));
                                    })
                                    ->hint(fn ($state): string => is_string($state) ? strlen($state).'/50' : '0/50')
                                    ->helperText('Unique identifier. Used for quick reference and search.'),

                                // ── Template Name ──
                                TextInput::make('name')
                                    ->label('Template Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->prefixIcon('heroicon-o-pencil')
                                    ->placeholder('Dell Latitude 5440')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        // Auto-generate code from name if code is empty
                                        if (blank($get('code')) && filled($state)) {
                                            $base = Str::upper(Str::slug($state, '-'));
                                            $set('code', Str::limit($base, 50, ''));
                                        }
                                    })
                                    ->helperText('Descriptive name shown in dropdowns and lists.'),

                                // ── Description ──
                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(4)
                                    ->maxLength(2000)
                                    ->columnSpanFull()
                                    ->placeholder('Write a short description about this asset template...')
                                    ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/2000')
                                    ->helperText('Include key details that help users identify when to use this template.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // MANUFACTURER DETAILS
                        // ═════════════════════════════════════════════════════
                        Section::make('Manufacturer Details')
                            ->description('Hardware and manufacturer identification details.')
                            ->icon('heroicon-o-cpu-chip')
                            ->collapsible()
                            ->schema([
                                // ── Manufacturer ──
                                TextInput::make('manufacturer')
                                    ->label('Manufacturer')
                                    ->maxLength(100)
                                    ->placeholder('Dell')
                                    ->prefixIcon('heroicon-o-building-office')
                                    ->helperText('e.g., Dell, HP, Apple, Cisco'),

                                // ── Model ──
                                TextInput::make('model')
                                    ->label('Model Series')
                                    ->maxLength(100)
                                    ->placeholder('Latitude')
                                    ->prefixIcon('heroicon-o-tag')
                                    ->helperText('Product line or series name.'),

                                // ── Model Number ──
                                TextInput::make('model_number')
                                    ->label('Model Number')
                                    ->maxLength(100)
                                    ->placeholder('5440')
                                    ->prefixIcon('heroicon-o-numbered-list')
                                    ->helperText('Specific model identifier.'),

                                // ── Part Number ──
                                TextInput::make('part_number')
                                    ->label('Part Number')
                                    ->maxLength(100)
                                    ->placeholder('DL-5440-2026')
                                    ->prefixIcon('heroicon-o-document-text')
                                    ->helperText('Manufacturer part number (MPN).'),

                                // ── SKU ──
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->maxLength(100)
                                    ->columnSpanFull()
                                    ->placeholder('SKU-0001')
                                    ->prefixIcon(Icons::QR_CODE)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Internal stock keeping unit. Must be unique.'),
                            ])
                            ->columns(2),
                    ]),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // STATUS & BEHAVIOR
                        // ═════════════════════════════════════════════════════
                        Section::make('Status & Behavior')
                            ->description('Control template visibility and usability.')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->compact()
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->onIcon('heroicon-o-check-circle')
                                    ->offIcon('heroicon-o-x-circle')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->helperText('Inactive templates will not appear in asset creation dropdowns.')
                                    ->hint(fn (Get $get): string => $get('is_active') ? 'Visible in selections' : 'Hidden from selections'),
                            ]),

                        // ═════════════════════════════════════════════════════
                        // FINANCIAL DEFAULTS
                        // ═════════════════════════════════════════════════════
                        Section::make('Financial Defaults')
                            ->description('Default financial and lifecycle configuration.')
                            ->icon('heroicon-o-banknotes')
                            ->collapsible()
                            ->schema([
                                // ── Purchase Cost ──
                                TextInput::make('default_purchase_cost')
                                    ->label('Default Purchase Cost')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix(config('ims.finance.currency', '$'))
                                    ->placeholder('1200.00')
                                    ->prefixIcon('heroicon-o-currency-dollar')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        $cost = floatval($state ?? 0);
                                        $salvage = floatval($get('default_salvage_value') ?? 0);
                                        if ($cost > 0) {
                                            $set('default_salvage_value', min($salvage, $cost));
                                        }
                                    })
                                    ->helperText('Typical purchase price for assets created from this template.'),

                                // ── Salvage Value ──
                                TextInput::make('default_salvage_value')
                                    ->label('Default Salvage Value')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix(config('ims.finance.currency', '$'))
                                    ->placeholder('100.00')
                                    ->prefixIcon('heroicon-o-arrow-down-circle')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        $cost = floatval($get('default_purchase_cost') ?? 0);
                                        $salvage = floatval($state ?? 0);
                                        if ($salvage > $cost && $cost > 0) {
                                            $set('default_salvage_value', $cost);
                                        }
                                    })
                                    ->helperText('Estimated residual value. Cannot exceed purchase cost.'),

                                // ── Warranty Duration ──
                                TextInput::make('default_warranty_months')
                                    ->label('Default Warranty')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->maxValue(120)
                                    ->default(12)
                                    ->suffix('months')
                                    ->prefixIcon('heroicon-o-shield-check')
                                    ->placeholder('12')
                                    ->helperText('Standard warranty period. 0 = no warranty.'),

                                // ── Lifecycle Duration ──
                                TextInput::make('default_lifecycle_months')
                                    ->label('Default Lifecycle')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(1)
                                    ->maxValue(600)
                                    ->default(60)
                                    ->suffix('months')
                                    ->prefixIcon('heroicon-o-clock')
                                    ->placeholder('60')
                                    ->helperText('Expected useful life before replacement.'),

                                // ── Maintenance Interval ──
                                TextInput::make('default_maintenance_interval_days')
                                    ->label('Maintenance Interval')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(1)
                                    ->maxValue(3650)
                                    ->default(90)
                                    ->suffix('days')
                                    ->prefixIcon('heroicon-o-wrench-screwdriver')
                                    ->placeholder('90')
                                    ->helperText('Recommended days between maintenance checks.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // SPECIFICATIONS
                        // ═════════════════════════════════════════════════════
                        Section::make('Specifications')
                            ->description('Technical specifications and predefined attributes.')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->collapsible()
                            ->schema([
                                // ── Technical Specifications ──
                                KeyValue::make('specifications')
                                    ->label('Technical Specifications')
                                    ->keyLabel('Specification')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('RAM')
                                    ->valuePlaceholder('16GB DDR5')
                                    ->addActionLabel('Add Specification')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText('Hardware specs like CPU, RAM, Storage, etc. These appear on asset detail pages.')
                                    ->hint('Re-orderable'),

                                // ── Default Attributes ──
                                KeyValue::make('default_attributes')
                                    ->label('Default Attributes')
                                    ->keyLabel('Attribute')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('Operating System')
                                    ->valuePlaceholder('Windows 11 Pro')
                                    ->addActionLabel('Add Attribute')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText('Default values applied to new assets. Users can override these during creation.')
                                    ->hint('Re-orderable'),
                            ]),
                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Basic Information')
                //                            ->description('Core details and classification for this asset template.')
                //                            ->icon(Icons::EXCLAMATION_MARK)
                //                            ->schema([
                //                                Select::make('category_id')
                //                                    ->label('Category')
                //                                    ->relationship(
                //                                        name: 'category',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn($query) => $query->where('is_active', true))
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->preload(),
                //
                //                                TextInput::make('code')
                //                                    ->label('Template Code')
                //                                    ->required()
                //                                    ->unique(ignoreRecord: true)
                //                                    ->maxLength(50)
                //                                    ->placeholder('LAPTOP-DELL-001'),
                //
                //                                TextInput::make('name')
                //                                    ->label('Template Name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->placeholder('Dell Latitude 5440')
                //                                    ->columnSpanFull(),
                //
                //                                Textarea::make('description')
                //                                    ->label('Description')
                //                                    ->rows(4)
                //                                    ->placeholder('Write a short description about this asset template...')
                //                                    ->columnSpanFull(),
                //                            ])
                //                            ->compact(),
                //                        Section::make('Manufacturer Details')
                //                            ->description('Hardware and manufacturer identification details.')
                //                            ->icon(Icons::OFFICE)
                //                            ->collapsible()
                //                            ->schema([
                //                                TextInput::make('manufacturer')
                //                                    ->placeholder('Dell'),
                //
                //                                TextInput::make('model')
                //                                    ->placeholder('Latitude'),
                //
                //                                TextInput::make('model_number')
                //                                    ->label('Model Number')
                //                                    ->placeholder('5440'),
                //
                //                                TextInput::make('part_number')
                //                                    ->label('Part Number')
                //                                    ->placeholder('DL-5440-2026'),
                //
                //                                TextInput::make('sku')
                //                                    ->label('SKU')
                //                                    ->placeholder('SKU-0001')
                //                                    ->columnSpanFull(),
                //                            ])
                //                            ->columns(2)
                //                            ->compact(),
                //                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Status & Behavior')
                //                            ->description('Control template visibility and usability.')
                //                            ->icon(Icons::SLIDER_HORIZONTAL)
                //                            ->schema([
                //
                //                                Toggle::make('is_active')
                //                                    ->label('Active')
                //                                    ->helperText('Inactive templates will not appear in selections.')
                //                                    ->default(true),
                //
                //                            ])
                //                            ->compact(),
                //                        Section::make('Financial Defaults')
                //                            ->description('Default financial and lifecycle configuration.')
                //                            ->icon(Icons::MONEY)
                //                            ->collapsible()
                //                            ->schema([
                //                                TextInput::make('default_purchase_cost')
                //                                    ->label('Purchase Cost')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency'))
                //                                    ->placeholder('1200'),
                //
                //                                TextInput::make('default_salvage_value')
                //                                    ->label('Salvage Value')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency'))
                //                                    ->placeholder('100'),
                //
                //                                TextInput::make('default_warranty_months')
                //                                    ->label('Warranty Duration')
                //                                    ->numeric()
                //                                    ->default(12)
                //                                    ->suffix('Months'),
                //
                //                                TextInput::make('default_lifecycle_months')
                //                                    ->label('Lifecycle Duration')
                //                                    ->numeric()
                //                                    ->default(60)
                //                                    ->suffix('Months'),
                //
                //                                TextInput::make('default_maintenance_interval_days')
                //                                    ->label('Maintenance Interval')
                //                                    ->numeric()
                //                                    ->default(90)
                //                                    ->suffix('Days'),
                //                            ])
                //                            ->columns(2)
                //                            ->compact(),
                //                        Section::make('Specifications')
                //                            ->description('Technical specifications and predefined attributes.')
                //                            ->icon(Icons::CPU)
                //                            ->collapsible()
                //                            ->schema([
                //
                //                                KeyValue::make('specifications')
                //                                    ->label('Technical Specifications')
                //                                    ->keyLabel('Specification')
                //                                    ->valueLabel('Value')
                //                                    ->keyPlaceholder('RAM')
                //                                    ->valuePlaceholder('16GB')
                //                                    ->addActionLabel('Add Specification')
                //                                    ->columnSpanFull(),
                //
                //                                KeyValue::make('default_attributes')
                //                                    ->label('Default Attributes')
                //                                    ->keyLabel('Attribute')
                //                                    ->valueLabel('Value')
                //                                    ->keyPlaceholder('Operating System')
                //                                    ->valuePlaceholder('Windows 11 Pro')
                //                                    ->addActionLabel('Add Attribute')
                //                                    ->columnSpanFull(),
                //
                //                            ])
                //                            ->compact(),
                //                    ]),
            ]);
    }

    public static function getForm()
    {
        return [
            Section::make('Basic Information')
                ->schema([
                    Select::make('category_id')
                        ->relationship('category', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50),
                    Textarea::make('description')
                        ->columnSpanFull(),
                    Toggle::make('is_active')
                        ->default(true),
                ])->columns(2),

            Section::make('Manufacturer & Model')
                ->schema([
                    TextInput::make('manufacturer'),
                    TextInput::make('model'),
                    TextInput::make('model_number'),
                    TextInput::make('part_number'),
                    TextInput::make('sku'),
                ])->columns(2),

            Section::make('Financial Defaults')
                ->schema([
                    TextInput::make('default_purchase_cost')
                        ->numeric()
                        ->prefix(config('ims.finance.currency')),
                    TextInput::make('default_salvage_value')
                        ->numeric()
                        ->prefix(config('ims.finance.currency')),
                    TextInput::make('default_warranty_months')
                        ->numeric()
                        ->default(12),
                    TextInput::make('default_lifecycle_months')
                        ->numeric()
                        ->default(60),
                    TextInput::make('default_maintenance_interval_days')
                        ->numeric()
                        ->default(90),
                ])->columns(2),

            Section::make('Technical Specifications')
                ->schema([
                    KeyValue::make('specifications')
                        ->keyLabel('Specification')
                        ->valueLabel('Value')
                        ->reorderable(),
                    KeyValue::make('default_attributes')
                        ->keyLabel('Attribute')
                        ->valueLabel('Default'),
                    KeyValue::make('power_requirements'),
                    KeyValue::make('environmental_requirements'),
                    TextInput::make('compliance_class')
                        ->maxLength(50),
                ])->collapsible(),

            Section::make('Schemas (JSON)')
                ->schema([
                    KeyValue::make('component_schema')
                        ->label('Component Schema'),
                    KeyValue::make('accessory_schema')
                        ->label('Accessory Schema'),
                    KeyValue::make('network_schema')
                        ->label('Network Schema'),
                ])->collapsible(),
        ];
    }
}
