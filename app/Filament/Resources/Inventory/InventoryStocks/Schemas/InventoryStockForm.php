<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Schemas;

use App\Models\V1\AssetType;
use App\Models\V1\InventoryStock;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class InventoryStockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Group::make()->schema([
                Section::make('Stock Information')
                    ->description('Warehouse inventory configuration.')
                    ->icon('heroicon-o-archive-box')
                    ->compact()
                    ->schema([
                        // ── Warehouse ──
                        Select::make('warehouse_id')
                            ->label('Warehouse')
                            ->relationship(
                                name: 'warehouse',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('is_active', true)
                                    ->orderBy('name'),
                            )
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-building-library')
                            ->placeholder('Select warehouse...')
                            ->live()
                            ->helperText(
                                'Storage location for this stock item.',
                            )
                            ->afterStateUpdated(
                                fn (Set $set) => $set('asset_type_id', null),
                            ),

                        // ── Asset Type ──
                        Select::make('asset_type_id')
                            ->label('Asset Type')
                            ->options(function (Get $get, $livewire) {
                                $warehouseId = $get('warehouse_id');
                                if (! $warehouseId) {
                                    return [];
                                }

                                $currentId = $livewire->record?->id;
                                $excluded = InventoryStock::query()
                                    ->where('warehouse_id', $warehouseId)
                                    ->when(
                                        $currentId,
                                        fn ($q) => $q->where(
                                            'id',
                                            '!=',
                                            $currentId,
                                        ),
                                    )
                                    ->pluck('asset_type_id');

                                return AssetType::query()
                                    ->where('is_active', true)
                                    ->when(
                                        $excluded->isNotEmpty(),
                                        fn ($q) => $q->whereNotIn(
                                            'id',
                                            $excluded,
                                        ),
                                    )
                                    ->orderBy('name')
                                    ->pluck('name', 'id');
                            })
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-cube')
                            ->placeholder(
                                fn (Get $get): string => $get('warehouse_id')
                                    ? 'Select asset type...'
                                    : 'Select a warehouse first...',
                            )
                            ->disabled(
                                fn (Get $get): bool => blank(
                                    $get('warehouse_id'),
                                ),
                            )
                            ->helperText(
                                fn (Get $get): string => blank(
                                    $get('warehouse_id'),
                                )
                                    ? 'Choose a warehouse first.'
                                    : 'Only asset types not already stocked in this warehouse.',
                            ),
                    ])
                    ->columns(2),

                // ═════════════════════════════════════════════════════
                // STORAGE & COST
                // ═════════════════════════════════════════════════════
                Section::make('Storage & Cost')
                    ->description('Physical storage and cost details.')
                    ->icon('heroicon-o-map-pin')
                    ->compact()
                    ->schema([
                        // ── Unit Cost ──
                        TextInput::make('unit_cost')
                            ->label('Unit Cost')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', '$'))
                            ->prefixIcon('heroicon-o-currency-dollar')
                            ->placeholder('125.00')
                            ->helperText(
                                'Average cost per unit for valuation.',
                            ),

                        // ── Bin Location ──
                        TextInput::make('bin_location')
                            ->label('Bin Location')
                            ->maxLength(50)
                            ->prefixIcon('heroicon-o-square-3-stack-3d')
                            ->placeholder('BIN-A12')
                            ->helperText(
                                'Specific storage bin or shelf location.',
                            ),

                        // ── Aisle ──
                        TextInput::make('aisle')
                            ->label('Aisle / Zone')
                            ->maxLength(20)
                            ->prefixIcon('heroicon-o-arrows-right-left')
                            ->placeholder('Aisle-05')
                            ->helperText('Warehouse aisle or zone identifier.'),
                    ])
                    ->columns(3),

                // ═════════════════════════════════════════════════════
                // ADDITIONAL METADATA
                // ═════════════════════════════════════════════════════
                Section::make('Additional Metadata')
                    ->description('Custom fields and extended data.')
                    ->icon('heroicon-o-circle-stack')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn ($operation) => $operation === 'edit')
                    ->schema([
                        KeyValue::make('metadata')
                            ->label('Custom Metadata')
                            ->keyLabel('Key')
                            ->valueLabel('Value')
                            ->keyPlaceholder('e.g., supplier_batch')
                            ->valuePlaceholder('e.g., BATCH-2026-A')
                            ->addActionLabel('Add Metadata')
                            ->reorderable()
                            ->columnSpanFull()
                            ->helperText(
                                'Custom key-value pairs for warehouse-specific data.',
                            ),
                    ]),
            ]),

            Group::make()->schema([
                Section::make('Quantity Management')
                    ->description(
                        'Inventory quantities and replenishment rules.',
                    )
                    ->icon('heroicon-o-chart-bar')
                    ->compact()
                    ->schema([
                        // ── Quantity On Hand ──
                        TextInput::make('quantity_on_hand')
                            ->label('Quantity On Hand')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-archive-box')
                            ->placeholder('0')
                            ->live(onBlur: true)
                            ->helperText(
                                'Physical stock currently in warehouse.',
                            )
                            ->afterStateUpdated(function (
                                Get $get,
                                Set $set,
                                $state,
                            ): void {
                                $reserved = (int) $get('quantity_reserved');
                                $set(
                                    'quantity_available',
                                    max(0, (int) $state - $reserved),
                                );
                            }),

                        // ── Quantity Reserved ──
                        TextInput::make('quantity_reserved')
                            ->label('Quantity Reserved')
                            ->numeric()
                            ->integer()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-lock-closed')
                            ->helperText(
                                'Allocated to pending orders or work orders.',
                            ),

                        // ── Quantity Available ──
                        TextInput::make('quantity_available')
                            ->label('Quantity Available')
                            ->numeric()
                            ->integer()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-check-circle')
                            ->helperText(
                                'On Hand minus Reserved. Auto-calculated.',
                            )
                            ->hintColor(
                                fn (Get $get): string => (int) $get(
                                    'quantity_available',
                                ) <= (int) $get('reorder_point')
                                    ? 'danger'
                                    : 'success',
                            ),

                        // ── Reservation Expires At ──
                        DateTimePicker::make('reservation_expires_at')
                            ->label('Reservation Expires')
                            ->nullable()
                            ->seconds(false)
                            ->native(false)
                            ->prefixIcon('heroicon-o-clock')
                            ->minDate(now())
                            ->helperText(
                                'Optional. When reserved stock becomes available again.',
                            ),
                    ])
                    ->columns(2),

                Section::make('Inventory Thresholds')
                    ->description('Stock control and procurement triggers.')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->compact()
                    ->schema([
                        // ── Minimum Quantity ──
                        TextInput::make('minimum_quantity')
                            ->label('Minimum Quantity')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-arrow-down-circle')
                            ->placeholder('0')
                            ->helperText(
                                'Safety stock level. Alerts trigger below this.',
                            ),

                        // ── Maximum Quantity ──
                        TextInput::make('maximum_quantity')
                            ->label('Maximum Quantity')
                            ->numeric()
                            ->integer()
                            ->nullable()
                            ->minValue(0)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-arrow-up-circle')
                            ->placeholder('Unlimited')
                            ->helperText('Optional warehouse capacity cap.'),

                        // ── Reorder Point ──
                        TextInput::make('reorder_point')
                            ->label('Reorder Point')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-bell-alert')
                            ->placeholder('10')
                            ->live(onBlur: true)
                            ->helperText(
                                'Trigger procurement when available stock drops to this level.',
                            )
                            ->afterStateUpdated(function (
                                Set $set,
                                Get $get,
                                $state,
                            ): void {
                                $min = (int) $get('minimum_quantity');
                                if ((int) $state < $min) {
                                    $set('reorder_point', $min);
                                }
                            }),

                        // ── Reorder Quantity ──
                        TextInput::make('reorder_quantity')
                            ->label('Reorder Quantity')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-shopping-cart')
                            ->placeholder('50')
                            ->helperText(
                                'Suggested quantity to order when reorder point is reached.',
                            ),
                    ])
                    ->columns(2),
            ]),
            //                Group::make()
            //                    ->schema([
            //                        Section::make('Stock Information')
            //                            ->description('Warehouse inventory configuration.')
            //                            ->icon(Icons::ASSET_TYPE)
            //                            ->schema([
            //                                Select::make('warehouse_id')
            //                                    ->relationship(
            //                                        name: 'warehouse',
            //                                        titleAttribute: 'name',
            //                                        modifyQueryUsing: fn($query) => $query->where('is_active', true))
            //                                    ->required()
            //                                    ->searchable()
            //                                    ->preload()
            //                                    ->live()
            //                                    ->placeholder('Select Warehouse')
            //                                    ->afterStateUpdated(
            //                                        fn(callable $set) => $set('asset_type_id', null)),
            //
            //                                Select::make('asset_type_id')
            //                                    ->label('Asset Type')
            //                                    ->options(function (Get $get, $livewire) {
            //                                        $warehouseId = $get('warehouse_id');
            //                                        if (!$warehouseId) {
            //                                            return [];
            //                                        }
            //                                        $currentId = $livewire->record?->id;
            //                                        $excluded = InventoryStock::query()
            //                                            ->where('warehouse_id', $warehouseId)
            //                                            ->when($currentId,
            //                                                fn($q) => $q->where('id', '!=', $currentId))
            //                                            ->pluck('asset_type_id');
            //                                        return AssetType::query()
            //                                            ->where('is_active', true)
            //                                            ->when($excluded->isNotEmpty(),
            //                                                fn($q) => $q->whereNotIn('id', $excluded))
            //                                            ->pluck('name', 'id');
            //                                    })
            //                                    ->required()
            //                                    ->searchable()
            //                                    ->preload()
            //                                    ->placeholder('Select Asset Type'),
            //                            ])
            //                            ->columns(2),
            //
            //                        Section::make('Storage & Cost')
            //                            ->description('Physical storage and cost details.')
            //                            ->icon('heroicon-o-archive-box')
            //                            ->schema([
            //                                TextInput::make('unit_cost')
            //                                    ->numeric()
            //                                    ->prefix(config('ims.finance.currency'))
            //                                    ->placeholder('125.00'),
            //                                TextInput::make('bin_location')
            //                                    ->maxLength(50)
            //                                    ->placeholder('BIN-A12'),
            //                                TextInput::make('aisle')
            //                                    ->maxLength(20)
            //                                    ->placeholder('Aisle-05'),
            //                            ])
            //                            ->columns(3),
            //
            //                        Section::make('Additional Metadata')
            //                            ->icon('heroicon-o-circle-stack')
            //                            ->collapsible()
            //                            ->schema([
            //                                KeyValue::make('metadata')
            //                                    ->keyLabel('Key')
            //                                    ->valueLabel('Value')
            //                                    ->addActionLabel('Add Metadata')
            //                                    ->reorderable()
            //                                    ->columnSpanFull(),
            //                            ]),
            //                    ]),
            //
            //                Group::make()
            //                    ->schema([
            //                        Section::make('Quantity Management')
            //                            ->description('Inventory quantities and replenishment rules.')
            //                            ->icon('heroicon-o-chart-bar')
            //                            ->schema([
            //                                TextInput::make('quantity_on_hand')
            //                                    ->numeric()
            //                                    ->required()
            //                                    ->default(0)
            //                                    ->minValue(0)
            //                                    ->suffix('Units')
            //                                    ->live(onBlur: true)
            //                                    ->afterStateUpdated(
            //                                        function (Get $get, Set $set, $state): void {
            //                                            $reserved = (int)$get('quantity_reserved');
            //                                            $set('quantity_available', max(0, (int)$state - $reserved));
            //                                        }),
            //
            //                                TextInput::make('quantity_reserved')
            //                                    ->numeric()
            //                                    ->default(0)
            //                                    ->disabled()
            //                                    ->dehydrated(false)
            //                                    ->suffix('Units')
            //                                    ->helperText('Managed by reservations.'),
            //
            //                                TextInput::make('quantity_available')
            //                                    ->numeric()
            //                                    ->default(0)
            //                                    ->disabled()
            //                                    ->dehydrated(false)
            //                                    ->suffix('Units')
            //                                    ->helperText('Calculated automatically.'),
            //
            //                                DateTimePicker::make('reservation_expires_at')
            //                                    ->nullable()
            //                                    ->seconds(false)
            //                                    ->helperText('Optional reservation expiry.'),
            //                            ])->columns(2),
            //
            //                        Section::make('Inventory Thresholds')
            //                            ->description('Stock control and procurement thresholds.')
            //                            ->icon('heroicon-o-exclamation-circle')
            //                            ->schema([
            //                                TextInput::make('minimum_quantity')
            //                                    ->numeric()
            //                                    ->required()
            //                                    ->default(0)
            //                                    ->minValue(0)
            //                                    ->suffix('Units')
            //                                    ->helperText('Minimum safe stock level.'),
            //
            //                                TextInput::make('maximum_quantity')
            //                                    ->numeric()
            //                                    ->nullable()
            //                                    ->minValue(0)
            //                                    ->suffix('Units')
            //                                    ->helperText('Optional warehouse cap.'),
            //
            //                                TextInput::make('reorder_point')
            //                                    ->numeric()
            //                                    ->required()
            //                                    ->default(0)
            //                                    ->minValue(0)
            //                                    ->suffix('Units')
            //                                    ->helperText('Trigger procurement below this level.'),
            //
            //                                TextInput::make('reorder_quantity')
            //                                    ->numeric()
            //                                    ->required()
            //                                    ->default(0)
            //                                    ->minValue(0)
            //                                    ->suffix('Units')
            //                                    ->helperText('Suggested replenishment quantity.'),
            //                            ])->columns(2),
            //                    ]),
        ]);
    }
}
