<?php

namespace App\Filament\Resources\Core\Assets\Schemas;

use App\Enums\V1\AssetStatus;
use App\Enums\V1\LifecyclePhase;
use App\Enums\V1\Ownership;
use App\Models\V1\InventoryWarehouse;
use App\Services\V1\AssetTagService;
use Bjanczak\FilamentFlexFields\Filament\Forms\Components\Spatie\FlexSpatieMediaLibraryFileUpload;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\SegmentTabs;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\SegmentTabs\SegmentTab;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class AssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                SegmentTabs::make('Account')
                    ->tabs([
                        SegmentTab::make('Basic Information')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('asset_tag')
                                        ->label('Asset Tag')
                                        ->prefixIcon('heroicon-o-tag')
                                        ->helperText('Auto-generated and read-only. Format: ASSET-XXXXX.')
                                        ->unique(ignoreRecord: true)
                                        ->default(fn () => AssetTagService::generate())
                                        ->maxLength(50)
                                        ->readOnly()
                                        ->disabled()
                                        ->dehydrated(true) // Ensure it still saves to DB
                                        ->extraAttributes(['class' => 'opacity-75']),

                                    // ── Asset Type ──
                                    Select::make('asset_type_id')
                                        ->label('Asset Type')
                                        ->relationship('assetType', 'name')
                                        ->required()
                                        ->searchable()
//                                        ->preload()
                                        ->prefixIcon('heroicon-o-cube')
                                        ->live(onBlur: false)
                                        ->afterStateUpdated(function (Set $set) {
                                            $set('category_id', null); // Reset category when type changes
                                        })
                                        ->helperText('Determines available categories and validation rules.'),

                                    // ── Name ──
                                    TextInput::make('name')
                                        ->label('Asset Name')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpanFull()
                                        ->prefixIcon('heroicon-o-pencil')
                                        ->placeholder('e.g., Dell Latitude 7430 Laptop')
                                        ->autocomplete(false)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            $set('slug', Str::slug($state));
                                        }),

                                    Select::make('category_id')
                                        ->label('Category')
                                        ->relationship(
                                            name: 'category',
                                            titleAttribute: 'name',
                                            modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                                ->where('is_active', true)
                                        )
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->prefixIcon('heroicon-o-folder')
                                        ->placeholder('Select an asset type first...')
                                        ->disabled(fn (Get $get): bool => blank($get('asset_type_id')))
                                        ->helperText(fn (Get $get): string => blank($get('asset_type_id'))
                                            ? 'Please select an Asset Type first.'
                                            : 'Only active categories for the selected type are shown.'
                                        ),

                                    Select::make('status')
                                        ->label('Current Status')
                                        ->options(AssetStatus::class)
                                        ->default(AssetStatus::DRAFT)
                                        ->required()
                                        ->prefixIcon('heroicon-o-signal')
                                        ->live()
                                        ->helperText('Initial status only. Use "Change Status" action for deployment, assignment, etc.')
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            if ($state === AssetStatus::DEPLOYED) {
                                                $set('deployment_date', now());
                                            }
                                        }),

                                    // ── Lifecycle Phase ──
                                    Select::make('lifecycle_phase')
                                        ->label('Lifecycle Phase')
                                        ->options(LifecyclePhase::class)
                                        ->default(LifecyclePhase::PROCUREMENT)
                                        ->prefixIcon('heroicon-o-arrow-path')
                                        ->required(),

                                    // ── Ownership ──
                                    Select::make('ownership')
                                        ->label('Ownership Type')
                                        ->options(Ownership::class)
                                        ->default(Ownership::OWNED)
                                        ->prefixIcon('heroicon-o-shield-check')
                                        ->required(),

                                    // ── Description ──
                                    Textarea::make('description')
                                        ->label('Description / Notes')
                                        ->columnSpanFull()
                                        ->rows(3)
                                        ->maxLength(1000)
                                        ->placeholder('Enter any additional details about this asset...')
                                        ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/1000'),
                                ])->columnSpanFull()->columns(2),
                            ]),
                        SegmentTab::make('Financial & Depreciation')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('purchase_cost')
                                        ->label('Purchase Cost')
                                        ->numeric()
                                        ->prefix(config('ims.finance.currency', '$'))
                                        ->minValue(0)
                                        ->step(0.01)
                                        ->placeholder('0.00')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            if (blank($state)) {
                                                $set('current_value', null);

                                                return;
                                            }
                                            $salvage = $get('salvage_value') ?? 0;
                                            $set('current_value', max(0, $state - $salvage));
                                        })
                                        ->helperText('Original purchase price including taxes & fees.'),

                                    // ── Salvage Value ──
                                    TextInput::make('salvage_value')
                                        ->label('Salvage / Residual Value')
                                        ->numeric()
                                        ->prefix(config('ims.finance.currency', '$'))
                                        ->minValue(0)
                                        ->step(0.01)
                                        ->default(0)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            $cost = $get('purchase_cost');
                                            if (blank($cost)) {
                                                return;
                                            }
                                            $salvage = $state ?? 0;
                                            $set('current_value', max(0, $cost - $salvage));
                                        })
                                        ->helperText('Estimated value at end of useful life.'),

                                    // ── Current Value (Computed) ──
                                    TextInput::make('current_value')
                                        ->label('Current Book Value')
                                        ->numeric()
                                        ->prefix(config('ims.finance.currency', '$'))
                                        ->disabled()
                                        ->dehydrated(false) // Computed field, don't save
                                        ->placeholder('Auto-calculated')
                                        ->prefixIcon('heroicon-o-calculator')
                                        ->helperText('Computed: Purchase Cost - Salvage Value.'),

                                    // ── Depreciation Method ──
                                    Select::make('depreciation_method')
                                        ->label('Depreciation Method')
                                        ->options([
                                            'straight_line' => 'Straight Line',
                                            'declining_balance' => 'Declining Balance',
                                            'sum_of_years_digits' => 'Sum of Years\' Digits',
                                            'units_of_production' => 'Units of Production',
                                        ])
                                        ->prefixIcon('heroicon-o-chart-bar')
                                        ->live()
                                        ->helperText('Method used to calculate depreciation over time.'),

                                    // ── Useful Life ──
                                    TextInput::make('useful_life_months')
                                        ->label('Useful Life (Months)')
                                        ->numeric()
                                        ->integer()
                                        ->minValue(1)
                                        ->maxValue(600) // 50 years max
                                        ->suffix('months')
                                        ->placeholder('36')
                                        ->helperText('Total expected useful life in months.'),

                                    // ── Purchase Date ──
                                    DatePicker::make('purchase_date')
                                        ->label('Purchase Date')
                                        ->prefixIcon('heroicon-o-calendar')
                                        ->maxDate(now())
                                        ->native(false)
                                        ->closeOnDateSelection()
                                        ->helperText('Date the asset was acquired.'),

                                    // ── Deployment Date ──
                                    DatePicker::make('deployment_date')
                                        ->label('Deployment / Commission Date')
                                        ->prefixIcon('heroicon-o-rocket-launch')
                                        ->minDate(fn (Get $get) => $get('purchase_date'))
                                        ->native(false)
                                        ->closeOnDateSelection()
                                        ->disabled(fn (Get $get): bool => ! in_array($get('status'), [AssetStatus::DEPLOYED, AssetStatus::IN_USE])
                                        )
                                        ->helperText(fn (Get $get): string => in_array($get('status'), [AssetStatus::DEPLOYED, AssetStatus::IN_USE])
                                            ? 'Date the asset was put into service.'
                                            : 'Only available when status is Deployed or In Use.'
                                        ),
                                ])->columnSpanFull()->columns(2),
                            ]),
                        SegmentTab::make('Attachments')
                            ->icon('heroicon-o-paper-clip')
                            ->schema([
                                Section::make()->schema([
                                    FlexSpatieMediaLibraryFileUpload::make('asset_photos')
                                        ->label('Main Photo')
                                        ->image()
                                        ->collection('asset-photos')
                                        ->maxSize(2048) // 2MB
                                        ->imageEditor()
                                        ->imageEditorAspectRatios([
                                            null,
                                            '16:9',
                                            '4:3',
                                            '1:1',
                                        ])
                                        ->imagePreviewHeight('250')
                                        ->panelLayout('integrated')
                                        ->helperText('Recommended: 1200x800px, max 2MB.'),

                                    // ── Documents ──
                                    FlexSpatieMediaLibraryFileUpload::make('documents')
                                        ->label('Supporting Documents')
                                        ->multiple()
                                        ->collection('asset-documents')
                                        ->maxSize(5120) // 5MB
                                        ->acceptedFileTypes([
                                            'application/pdf',
                                            'application/msword',
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                            'image/*',
                                        ])
                                        ->maxFiles(10)
                                        ->panelLayout('grid')
                                        ->helperText('Invoices, warranties, manuals, etc. Max 5MB each, up to 10 files.'),
                                ]),
                            ]),
                        SegmentTab::make('Location & Assignment')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Section::make()->schema([
                                    Select::make('vendor_id')
                                        ->label('Vendor / Supplier')
                                        ->relationship(
                                            name: 'vendor',
                                            titleAttribute: 'name',
                                            modifyQueryUsing: fn (Builder $query) => $query->where('is_active', true)
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->prefixIcon('heroicon-o-building-storefront')
                                        ->placeholder('Select vendor...')
                                        ->helperText('Supplier from whom the asset was purchased.'),

                                    // ── Location ──
                                    Select::make('location_id')
                                        ->label('Current Location')
                                        ->relationship(
                                            name: 'location',
                                            titleAttribute: 'name',
                                            modifyQueryUsing: fn (Builder $query) => $query->where('is_active', true)
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->prefixIcon('heroicon-o-map')
                                        ->placeholder('Select location...')
                                        ->helperText('Physical location where the asset is stored or used.'),

                                    // ── Source Warehouse ──
                                    Select::make('source_warehouse_id')
                                        ->label('Source Warehouse')
                                        ->options(
                                            fn () => InventoryWarehouse::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->pluck('name', 'id')
                                        )
                                        ->searchable()
                                        ->prefixIcon('heroicon-o-building-library')
                                        ->nullable()
                                        ->dehydrated()
                                        ->hiddenOn('edit')
                                        ->helperText('Select a warehouse to decrement stock when this asset is created.')
                                        ->hint('Create only')
                                        ->hintColor('warning'),
                                ])->columns(2)->columnSpanFull(),
                            ]),
                    ])
                    ->variant('defualt')
                    ->fullWidth()
                    ->columnSpanFull(),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Basic Information')
                //                            ->icon('heroicon-o-clipboard-document-list')
                //                            ->compact()
                //                            ->collapsible()
                //                            ->schema([
                //                                // ── Asset Tag (Auto-generated, read-only) ──
                //                                TextInput::make('asset_tag')
                //                                    ->label('Asset Tag')
                //                                    ->prefixIcon('heroicon-o-tag')
                //                                    ->helperText('Auto-generated and read-only. Format: ASSET-XXXXX.')
                //                                    ->unique(ignoreRecord: true)
                //                                    ->default(fn() => AssetTagService::generate())
                //                                    ->maxLength(50)
                //                                    ->readOnly()
                //                                    ->disabled()
                //                                    ->dehydrated(true) // Ensure it still saves to DB
                //                                    ->extraAttributes(['class' => 'opacity-75']),
                //
                //                                // ── Asset Type ──
                //                                Select::make('asset_type_id')
                //                                    ->label('Asset Type')
                //                                    ->relationship('assetType', 'name')
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->prefixIcon('heroicon-o-cube')
                //                                    ->live(onBlur: false)
                //                                    ->afterStateUpdated(function (Set $set) {
                //                                        $set('category_id', null); // Reset category when type changes
                //                                    })
                //                                    ->helperText('Determines available categories and validation rules.'),
                //
                //                                // ── Name ──
                //                                TextInput::make('name')
                //                                    ->label('Asset Name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->columnSpanFull()
                //                                    ->prefixIcon('heroicon-o-pencil')
                //                                    ->placeholder('e.g., Dell Latitude 7430 Laptop')
                //                                    ->autocomplete(false)
                //                                    ->live(onBlur: true)
                //                                    ->afterStateUpdated(function (Set $set, $state) {
                //                                        $set('slug', \Illuminate\Support\Str::slug($state));
                //                                    }),
                //
                //                                // ── Category ──
                //                                Select::make('category_id')
                //                                    ->label('Category')
                //                                    ->relationship(
                //                                        name: 'category',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn(Builder $query, Get $get) => $query
                //                                            ->where('is_active', true)
                //                                    )
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->prefixIcon('heroicon-o-folder')
                //                                    ->placeholder('Select an asset type first...')
                //                                    ->disabled(fn(Get $get): bool => blank($get('asset_type_id')))
                //                                    ->helperText(fn(Get $get): string => blank($get('asset_type_id'))
                //                                        ? 'Please select an Asset Type first.'
                //                                        : 'Only active categories for the selected type are shown.'
                //                                    ),
                //
                //                                // ── Status ──
                //                                Select::make('status')
                //                                    ->label('Current Status')
                //                                    ->options(AssetStatus::class)
                //                                    ->default(AssetStatus::DRAFT)
                //                                    ->required()
                //                                    ->prefixIcon('heroicon-o-signal')
                //                                    ->live()
                //                                    ->helperText('Initial status only. Use "Change Status" action for deployment, assignment, etc.')
                //                                    ->afterStateUpdated(function (Set $set, $state) {
                //                                        if ($state === AssetStatus::DEPLOYED) {
                //                                            $set('deployment_date', now());
                //                                        }
                //                                    }),
                //
                //                                // ── Lifecycle Phase ──
                //                                Select::make('lifecycle_phase')
                //                                    ->label('Lifecycle Phase')
                //                                    ->options(LifecyclePhase::class)
                //                                    ->default(LifecyclePhase::PROCUREMENT)
                //                                    ->prefixIcon('heroicon-o-arrow-path')
                //                                    ->required(),
                //
                //                                // ── Ownership ──
                //                                Select::make('ownership')
                //                                    ->label('Ownership Type')
                //                                    ->options(Ownership::class)
                //                                    ->default(Ownership::OWNED)
                //                                    ->prefixIcon('heroicon-o-shield-check')
                //                                    ->required(),
                //
                //                                // ── Description ──
                //                                Textarea::make('description')
                //                                    ->label('Description / Notes')
                //                                    ->columnSpanFull()
                //                                    ->rows(3)
                //                                    ->maxLength(1000)
                //                                    ->placeholder('Enter any additional details about this asset...')
                //                                    ->hint(fn($state): string => (is_string($state) ? strlen($state) : 0) . '/1000'),
                //                            ])
                //                            ->columns(2),

                // ═════════════════════════════════════════════════════
                // FINANCIAL & DEPRECIATION
                // ═════════════════════════════════════════════════════
                //                        Section::make('Financial & Depreciation')
                //                            ->icon('heroicon-o-currency-dollar')
                //                            ->compact()
                //                            ->collapsible()
                //                            ->schema([
                // ── Purchase Cost ──
                //                                TextInput::make('purchase_cost')
                //                                    ->label('Purchase Cost')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency', '$'))
                //                                    ->minValue(0)
                //                                    ->step(0.01)
                //                                    ->placeholder('0.00')
                //                                    ->live(onBlur: true)
                //                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                //                                        if (blank($state)) {
                //                                            $set('current_value', null);
                //                                            return;
                //                                        }
                //                                        $salvage = $get('salvage_value') ?? 0;
                //                                        $set('current_value', max(0, $state - $salvage));
                //                                    })
                //                                    ->helperText('Original purchase price including taxes & fees.'),
                //
                //                                // ── Salvage Value ──
                //                                TextInput::make('salvage_value')
                //                                    ->label('Salvage / Residual Value')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency', '$'))
                //                                    ->minValue(0)
                //                                    ->step(0.01)
                //                                    ->default(0)
                //                                    ->live(onBlur: true)
                //                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                //                                        $cost = $get('purchase_cost');
                //                                        if (blank($cost)) return;
                //                                        $salvage = $state ?? 0;
                //                                        $set('current_value', max(0, $cost - $salvage));
                //                                    })
                //                                    ->helperText('Estimated value at end of useful life.'),
                //
                //                                // ── Current Value (Computed) ──
                //                                TextInput::make('current_value')
                //                                    ->label('Current Book Value')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency', '$'))
                //                                    ->disabled()
                //                                    ->dehydrated(false) // Computed field, don't save
                //                                    ->placeholder('Auto-calculated')
                //                                    ->prefixIcon('heroicon-o-calculator')
                //                                    ->helperText('Computed: Purchase Cost - Salvage Value.'),
                //
                //                                // ── Depreciation Method ──
                //                                Select::make('depreciation_method')
                //                                    ->label('Depreciation Method')
                //                                    ->options([
                //                                        'straight_line' => 'Straight Line',
                //                                        'declining_balance' => 'Declining Balance',
                //                                        'sum_of_years_digits' => 'Sum of Years\' Digits',
                //                                        'units_of_production' => 'Units of Production',
                //                                    ])
                //                                    ->prefixIcon('heroicon-o-chart-bar')
                //                                    ->live()
                //                                    ->helperText('Method used to calculate depreciation over time.'),
                //
                //                                // ── Useful Life ──
                //                                TextInput::make('useful_life_months')
                //                                    ->label('Useful Life (Months)')
                //                                    ->numeric()
                //                                    ->integer()
                //                                    ->minValue(1)
                //                                    ->maxValue(600) // 50 years max
                //                                    ->suffix('months')
                //                                    ->placeholder('36')
                //                                    ->helperText('Total expected useful life in months.'),
                //
                //                                // ── Purchase Date ──
                //                                DatePicker::make('purchase_date')
                //                                    ->label('Purchase Date')
                //                                    ->prefixIcon('heroicon-o-calendar')
                //                                    ->maxDate(now())
                //                                    ->native(false)
                //                                    ->closeOnDateSelection()
                //                                    ->helperText('Date the asset was acquired.'),
                //
                //                                // ── Deployment Date ──
                //                                DatePicker::make('deployment_date')
                //                                    ->label('Deployment / Commission Date')
                //                                    ->prefixIcon('heroicon-o-rocket-launch')
                //                                    ->minDate(fn(Get $get) => $get('purchase_date'))
                //                                    ->native(false)
                //                                    ->closeOnDateSelection()
                //                                    ->disabled(fn(Get $get): bool => !in_array($get('status'), [AssetStatus::DEPLOYED, AssetStatus::IN_USE])
                //                                    )
                //                                    ->helperText(fn(Get $get): string => in_array($get('status'), [AssetStatus::DEPLOYED, AssetStatus::IN_USE])
                //                                        ? 'Date the asset was put into service.'
                //                                        : 'Only available when status is Deployed or In Use.'
                //                                    ),
                //                            ])
                //                            ->columns(2),
                //                    ]),

                //                Group::make()
                //                    ->schema([
                //                        Section::make('Attachments')
                //                            ->icon('heroicon-o-paper-clip')
                //                            ->collapsible()
                //                            ->collapsed(fn($operation) => $operation === 'edit') // Collapsed on edit if no files
                //                            ->schema([
                //                                // ── Main Photo ──
                //                                FlexSpatieMediaLibraryFileUpload::make('asset_photos')
                //                                    ->label('Main Photo')
                //                                    ->image()
                //                                    ->collection('asset-photos')
                //                                    ->maxSize(2048) // 2MB
                //                                    ->imageEditor()
                //                                    ->imageEditorAspectRatios([
                //                                        null,
                //                                        '16:9',
                //                                        '4:3',
                //                                        '1:1',
                //                                    ])
                //                                    ->imagePreviewHeight('250')
                //                                    ->panelLayout('integrated')
                //                                    ->helperText('Recommended: 1200x800px, max 2MB.'),
                //
                //                                // ── Documents ──
                //                                FlexSpatieMediaLibraryFileUpload::make('documents')
                //                                    ->label('Supporting Documents')
                //                                    ->multiple()
                //                                    ->collection('asset-documents')
                //                                    ->maxSize(5120) // 5MB
                //                                    ->acceptedFileTypes([
                //                                        'application/pdf',
                //                                        'application/msword',
                //                                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                //                                        'image/*',
                //                                    ])
                //                                    ->maxFiles(10)
                //                                    ->panelLayout('grid')
                //                                    ->helperText('Invoices, warranties, manuals, etc. Max 5MB each, up to 10 files.'),
                //                            ]),

                // ═════════════════════════════════════════════════════
                // LOCATION & ASSIGNMENT
                // ═════════════════════════════════════════════════════
                //                        Section::make('Location & Assignment')
                //                            ->icon('heroicon-o-map-pin')
                //                            ->compact()
                //                            ->collapsible()
                //                            ->schema([
                //                                // ── Vendor ──
                //                                Select::make('vendor_id')
                //                                    ->label('Vendor / Supplier')
                //                                    ->relationship(
                //                                        name: 'vendor',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn(Builder $query) => $query->where('is_active', true)
                //                                    )
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->prefixIcon('heroicon-o-building-storefront')
                //                                    ->placeholder('Select vendor...')
                //                                    ->helperText('Supplier from whom the asset was purchased.'),
                //
                //                                // ── Location ──
                //                                Select::make('location_id')
                //                                    ->label('Current Location')
                //                                    ->relationship(
                //                                        name: 'location',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn(Builder $query) => $query->where('is_active', true)
                //                                    )
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->prefixIcon('heroicon-o-map')
                //                                    ->placeholder('Select location...')
                //                                    ->helperText('Physical location where the asset is stored or used.'),
                //
                //                                // ── Source Warehouse ──
                //                                Select::make('source_warehouse_id')
                //                                    ->label('Source Warehouse')
                //                                    ->options(
                //                                        fn() => \App\Models\V1\InventoryWarehouse::query()
                //                                            ->where('is_active', true)
                //                                            ->orderBy('name')
                //                                            ->pluck('name', 'id')
                //                                    )
                //                                    ->searchable()
                //                                    ->prefixIcon('heroicon-o-building-library')
                //                                    ->nullable()
                //                                    ->dehydrated()
                //                                    ->hiddenOn('edit')
                //                                    ->helperText('Select a warehouse to decrement stock when this asset is created.')
                //                                    ->hint('Create only')
                //                                    ->hintColor('warning'),
                //                            ])
                //                            ->columns(2),
                //                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Basic Information')
                //                            ->compact()
                //                            ->schema([
                //                                TextInput::make('asset_tag')
                //                                    ->label('Asset Tag')
                //                                    ->helperText('This is a read-only field and will be automatically generated.')
                //                                    ->unique(ignoreRecord: true)
                //                                    ->default(fn() => AssetTagService::generate())
                //                                    ->maxLength(50)
                //                                    ->readOnly()
                //                                    ->rule(fn($get) => static function ($attribute, $value, $fail) use ($get): void {
                //                                        $exists = \App\Models\V1\Asset::where('serial_number', $value)
                //                                            ->where('asset_type_id', $get('asset_type_id'))
                //                                            ->where('id', '!=', $get('id'))
                //                                            ->exists();
                //                                        if ($exists) {
                //                                            $fail('This serial number is already used for another asset of the same type.');
                //                                        }
                //                                    }),
                //                                Select::make('asset_type_id')
                //                                    ->label('Asset Type')
                //                                    ->relationship('assetType', 'name')
                //                                    ->required()
                //                                    ->searchable(),
                //                                TextInput::make('name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->columnSpanFull(),
                //                                Select::make('category_id')
                //                                    ->relationship(
                //                                        name: 'category',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn($query) => $query->where('is_active', true)
                //                                    )->required()
                //                                    ->searchable()->preload(),
                //                                Select::make('status')
                //                                    ->options([
                //                                        'draft' => 'Draft',
                //                                        'ordered' => 'Ordered',
                //                                        'received' => 'Received',
                //                                        'in_storage' => 'In Storage',
                //                                    ])
                //                                    ->default(AssetStatus::DRAFT)
                //                                    ->required()
                //                                    ->helperText('Initial status only. Use "Change Status" action later for deployment, assignment, etc.'),
                //                                Select::make('lifecycle_phase')
                //                                    ->options(LifecyclePhase::class)
                //                                    ->default(LifecyclePhase::PROCUREMENT),
                //                                Select::make('ownership')
                //                                    ->options(Ownership::class)
                //                                    ->default(Ownership::OWNED),
                //                                Textarea::make('description')
                //                                    ->columnSpanFull(),
                //                            ])
                //                            ->columns(2),
                //                        Section::make('Financial & Depreciation')
                //                            ->compact()
                //                            ->schema([
                //                                TextInput::make('purchase_cost')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency')),
                //                                TextInput::make('salvage_value')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency')),
                //                                TextInput::make('current_value')
                //                                    ->numeric()
                //                                    ->prefix(config('ims.finance.currency'))
                //                                    ->disabled()
                //                                    ->dehydrated(false),
                //                                Select::make('depreciation_method')
                //                                    ->options([
                //                                        'straight_line' => 'Straight Line',
                //                                        'declining_balance' => 'Declining Balance',
                //                                    ]),
                //                                TextInput::make('useful_life_months')
                //                                    ->numeric()
                //                                    ->minValue(1),
                //                                DatePicker::make('purchase_date'),
                //                                DatePicker::make('deployment_date'),
                //                            ])
                //                            ->columns(2),
                //                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Attachments')
                //                            ->schema([
                //                                SpatieMediaLibraryFileUpload::make('asset_photos')
                //                                    ->label('Main Photo')
                //                                    ->image()
                //                                    ->collection('asset-photos')
                //                                    ->maxSize(2048),
                //                                SpatieMediaLibraryFileUpload::make('documents')
                //                                    ->label('Documents')
                //                                    ->multiple()
                //                                    ->collection('asset-documents')
                //                                    ->maxSize(5120),
                //                            ])->collapsible(),
                //                        Section::make('Location & Assignment')
                //                            ->compact()
                //                            ->schema([
                //                                Select::make('vendor_id')
                //                                    ->relationship('vendor', 'name')
                //                                    ->searchable()
                //                                    ->preload(),
                //                                Select::make('location_id')
                //                                    ->relationship('location', 'name')
                //                                    ->searchable()
                //                                    ->preload(),
                //                                Select::make('source_warehouse_id')
                //                                    ->label('Source Warehouse (if taking from stock)')
                //                                    ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                //                                    ->nullable()
                //                                    ->dehydrated()
                //                                    ->helperText('Select a warehouse to decrement stock when this asset is created.')
                //                                    ->hiddenOn('edit'),
                //                            ])
                //                            ->columns(2),
                //                    ]),
            ]);
    }
}
