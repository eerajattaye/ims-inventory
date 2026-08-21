<?php

namespace App\Filament\Resources\Core\AssetComponents\Schemas;

use App\Enums\V1\AssetComponentStatus;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class AssetComponentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // COMPONENT OVERVIEW
                        // ═════════════════════════════════════════════════════
                        Section::make('Component Overview')
                            ->description('Core component information and operational status.')
                            ->icon('heroicon-o-cpu-chip')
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
                                            ->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->prefixIcon('heroicon-o-server')
                                    ->placeholder('Select parent asset...')
                                    ->helperText('The asset this component belongs to.'),

                                // ── Component Type ──
                                Select::make('component_type_id')
                                    ->label('Component Type')
                                    ->relationship(
                                        name: 'componentType',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->prefixIcon('heroicon-o-tag')
                                    ->placeholder('e.g., Storage, Memory, PSU...')
                                    ->live()
                                    ->helperText('Determines capacity unit suggestions and validation rules.')
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        // Auto-suggest capacity units based on component type
                                        $unitMap = [
                                            'storage' => 'GB',
                                            'memory' => 'GB',
                                            'psu' => 'Watts',
                                            'cpu' => 'GHz',
                                            'network' => 'Mbps',
                                            'fan' => 'RPM',
                                        ];
                                        if ($state && isset($unitMap[$state])) {
                                            $set('capacity_unit', $unitMap[$state]);
                                        }
                                    }),

                                // ── Component Name ──
                                TextInput::make('name')
                                    ->label('Component Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-pencil')
                                    ->placeholder('Samsung SSD 990 Pro')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        // Auto-populate manufacturer/model if empty and name contains known brands
                                        if (blank($get('manufacturer')) && filled($state)) {
                                            $brands = ['Samsung', 'Intel', 'AMD', 'Nvidia', 'Corsair', 'WD', 'Seagate', 'Crucial', 'Kingston'];
                                            foreach ($brands as $brand) {
                                                if (stripos($state, $brand) !== false) {
                                                    $set('manufacturer', $brand);
                                                    break;
                                                }
                                            }
                                        }
                                    })
                                    ->helperText('Descriptive name including brand and model.'),

                                // ── Operational Status ──
                                Select::make('status')
                                    ->label('Operational Status')
                                    ->options(AssetComponentStatus::class)
                                    ->default(AssetComponentStatus::OPERATIONAL)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-signal')
                                    ->live()
                                    ->helperText('Current operational state of this component.')
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if ($state === AssetComponentStatus::DEGRADED) {
                                            $set('warranty_end_date', now());
                                        }
                                    }),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // CAPACITY & TECHNICAL SPECIFICATIONS
                        // ═════════════════════════════════════════════════════
                        Section::make('Capacity & Technical Specifications')
                            ->description('Performance, storage, power, or hardware specifications.')
                            ->icon('heroicon-o-circle-stack')
                            ->compact()
                            ->collapsible()
                            ->schema([
                                // ── Capacity ──
                                TextInput::make('capacity')
                                    ->label('Capacity / Performance')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefixIcon('heroicon-o-bolt')
                                    ->placeholder('1024')
                                    ->helperText('Numeric value only. Use the unit field for GB, TB, Watts, etc.'),

                                // ── Capacity Unit ──
                                TextInput::make('capacity_unit')
                                    ->label('Capacity Unit')
                                    ->maxLength(20)
                                    ->prefixIcon('heroicon-o-scale')
                                    ->placeholder('GB, TB, Watts, RPM, GHz')
                                    ->datalist([
                                        'GB',
                                        'TB',
                                        'MB',
                                        'Watts',
                                        'RPM',
                                        'GHz',
                                        'MHz',
                                        'Cores',
                                        'MB/s',
                                        'GB/s',
                                    ])
                                    ->helperText('Standard unit of measurement for this component type.'),

                                // ── Technical Specifications ──
                                KeyValue::make('specifications')
                                    ->label('Technical Specifications')
                                    ->keyLabel('Specification')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('Interface')
                                    ->valuePlaceholder('NVMe Gen4')
                                    ->addActionLabel('Add Specification')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText('Additional technical details like interface, form factor, cache size, etc.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // INSTALLATION & WARRANTY
                        // ═════════════════════════════════════════════════════
                        Section::make('Installation & Warranty')
                            ->description('Lifecycle and warranty tracking information.')
                            ->icon('heroicon-o-calendar-days')
                            ->compact()
                            ->schema([
                                // ── Installation Date ──
                                DatePicker::make('install_date')
                                    ->label('Installation Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-wrench')
                                    ->maxDate(now())
                                    ->closeOnDateSelection()
                                    ->live()
                                    ->helperText('Date this component was installed in the parent asset.')
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (filled($state) && blank($get('warranty_end_date'))) {
                                            // Default warranty to 3 years from install if not set
                                            $set('warranty_end_date', Carbon::parse($state)->addYears(3));
                                        }
                                    }),

                                // ── Warranty Expiry ──
                                DatePicker::make('warranty_end_date')
                                    ->label('Warranty Expiry Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-shield-check')
                                    ->minDate(fn (Get $get) => $get('install_date'))
                                    ->closeOnDateSelection()
                                    ->helperText('Must be equal to or after the installation date.'),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpan(8),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // MANUFACTURER & IDENTIFICATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Manufacturer & Identification')
                            ->description('Hardware vendor and identification details.')
                            ->icon('heroicon-o-building-office-2')
                            ->compact()
                            ->schema([
                                // ── Manufacturer ──
                                TextInput::make('manufacturer')
                                    ->label('Manufacturer')
                                    ->maxLength(100)
                                    ->placeholder('Samsung')
                                    ->prefixIcon('heroicon-o-building-office')
                                    ->datalist([
                                        'Samsung',
                                        'Intel',
                                        'AMD',
                                        'Nvidia',
                                        'Corsair',
                                        'Western Digital',
                                        'Seagate',
                                        'Crucial',
                                        'Kingston',
                                        'Micron',
                                        'SK Hynix',
                                        'Toshiba',
                                        'ASUS',
                                        'Gigabyte',
                                        'MSI',
                                    ])
                                    ->helperText('Component manufacturer or vendor.'),

                                // ── Model ──
                                TextInput::make('model')
                                    ->label('Model')
                                    ->maxLength(100)
                                    ->placeholder('990 PRO')
                                    ->prefixIcon('heroicon-o-cube')
                                    ->helperText('Product model name or series.'),

                                // ── Serial Number ──
                                TextInput::make('serial_number')
                                    ->label('Serial Number')
                                    ->maxLength(100)
                                    ->placeholder('SN-XXXX-XXXX')
                                    ->prefixIcon('heroicon-o-finger-print')
                                    ->unique(ignoreRecord: true)
                                    ->autocomplete(false)
                                    ->helperText('Unique serial number. Used for warranty and tracking.'),

                                // ── Part Number ──
                                TextInput::make('part_number')
                                    ->label('Part Number')
                                    ->maxLength(100)
                                    ->placeholder('PN-XXXX')
                                    ->prefixIcon('heroicon-o-document-text')
                                    ->helperText('Manufacturer part number (MPN).'),
                            ])
                            ->inlineLabel()
                            ->columns(1),

                        // ═════════════════════════════════════════════════════
                        // METADATA
                        // ═════════════════════════════════════════════════════
                        Section::make('Metadata')
                            ->description('Additional component metadata and custom information.')
                            ->icon('heroicon-o-adjustments-vertical')
                            ->compact()
                            ->collapsible()
                            ->collapsed(fn ($operation) => $operation === 'edit')
                            ->schema([
                                KeyValue::make('metadata')
                                    ->label('Custom Metadata')
                                    ->keyLabel('Key')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('e.g., firmware_version')
                                    ->valuePlaceholder('e.g., 1.2.3')
                                    ->addActionLabel('Add Metadata')
                                    ->reorderable()
                                    ->helperText('Custom key-value pairs for extensibility.'),
                            ]),
                    ])
                    ->columnSpan(4),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Component Overview')
                //                            ->description('Core component information and operational status.')
                //                            ->icon('heroicon-o-cpu-chip')
                //                            ->schema([
                //                                Select::make('asset_id')
                //                                    ->label('Parent Asset')
                //                                    ->relationship(
                //                                        name: 'asset',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn($query) => $query->where('is_active', true)
                //                                    )
                //                                    ->required()
                //                                    ->searchable(),
                //                                Select::make('component_type_id')
                //                                    ->label('Component Type')
                //                                    ->relationship(
                //                                        name: 'componentType',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn($query) => $query->where('is_active', true)
                //                                    )
                //                                    ->searchable(),
                //                                TextInput::make('name')
                //                                    ->label('Component Name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->placeholder('Samsung SSD 990 Pro'),
                //                                Select::make('status')
                //                                    ->label('Operational Status')
                //                                    ->options(AssetComponentStatus::class)
                //                                    ->default(AssetComponentStatus::OPERATIONAL)
                //                                    ->required()
                //                                    ->native(false),
                //                            ])->columns(2),
                //
                //                        Section::make('Capacity & Technical Specifications')
                //                            ->description('Performance, storage, power, or hardware specifications.')
                //                            ->icon('heroicon-o-circle-stack')
                //                            ->schema([
                //                                TextInput::make('capacity')
                //                                    ->numeric()
                //                                    ->label('Capacity')
                //                                    ->placeholder('1024'),
                //                                TextInput::make('capacity_unit')
                //                                    ->label('Capacity Unit')
                //                                    ->maxLength(20)
                //                                    ->placeholder('GB, TB, Watts, RPM'),
                //                                KeyValue::make('specifications')
                //                                    ->label('Technical Specifications')
                //                                    ->keyLabel('Specification')
                //                                    ->valueLabel('Value')
                //                                    ->addActionLabel('Add Specification')
                //                                    ->columnSpanFull(),
                //                            ])->columns(2),
                //
                //                        Section::make('Installation & Warranty')
                //                            ->description('Lifecycle and warranty tracking information.')
                //                            ->icon('heroicon-o-calendar-days')
                //                            ->schema([
                //                                DatePicker::make('install_date')
                //                                    ->label('Installation Date')
                //                                    ->native(false),
                //                                DatePicker::make('warranty_end_date')
                //                                    ->label('Warranty Expiry')
                //                                    ->native(false),
                //                            ])->columns(2),
                //                    ])
                //                    ->columnSpan(8),
                //
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Manufacturer & Identification')
                //                            ->description('Hardware vendor and identification details.')
                //                            ->icon('heroicon-o-building-office-2')
                //                            ->schema([
                //                                TextInput::make('manufacturer')
                //                                    ->placeholder('Samsung'),
                //                                TextInput::make('model')
                //                                    ->placeholder('990 PRO'),
                //                                TextInput::make('serial_number')
                //                                    ->placeholder('SN-XXXX-XXXX'),
                //                                TextInput::make('part_number')
                //                                    ->placeholder('PN-XXXX'),
                //                            ])->inlineLabel(),
                //
                //                        Section::make('Metadata')
                //                            ->description('Additional component metadata and custom information.')
                //                            ->icon('heroicon-o-circle-stack')
                //                            ->collapsible()
                //                            ->schema([
                //                                KeyValue::make('metadata')
                //                                    ->label('Metadata'),
                //                            ]),
                //                    ])
                //                    ->columnSpan(4),
            ])->columns(12);
    }
}
