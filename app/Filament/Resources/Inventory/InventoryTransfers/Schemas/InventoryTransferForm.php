<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Schemas;

use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class InventoryTransferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transfer Information')
                    ->description('Move inventory between warehouses with full tracking.')
                    ->icon('heroicon-o-arrows-right-left')
                    ->compact()
                    ->schema([
                        // ── Source Stock ──
                        Select::make('inventory_stock_id')
                            ->label('Source Stock')
                            ->options(function () {
                                return InventoryStock::query()
                                    ->with(['assetType', 'warehouse'])
                                    ->where('quantity_available', '>', 0)
                                    ->whereHas('warehouse', fn ($q) => $q->where('is_active', true))
                                    ->orderBy('asset_type_id')
                                    ->get()
                                    ->mapWithKeys(fn ($stock) => [
                                        $stock->id => "{$stock->assetType->name} — {$stock->warehouse->name} (Available: {$stock->quantity_available})",
                                    ]);
                            })
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-archive-box')
                            ->placeholder('Select stock to transfer...')
                            ->live()
                            ->helperText('Only stocks with available quantity are shown.')
                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                $stock = InventoryStock::with(['assetType', 'warehouse'])->find($state);
                                if ($stock) {
                                    $set('asset_type_id', $stock->asset_type_id);
                                    $set('from_warehouse_id', $stock->warehouse_id);
                                    $set('from_warehouse_name', $stock->warehouse->name);
                                    $set('max_quantity', $stock->quantity_available);
                                    $set('unit_cost', $stock->unit_cost);
                                    // Reset quantity if it exceeds new max
                                    $currentQty = $get('quantity');
                                    if (filled($currentQty) && (int) $currentQty > $stock->quantity_available) {
                                        $set('quantity', $stock->quantity_available);
                                    }
                                } else {
                                    $set('asset_type_id', null);
                                    $set('from_warehouse_id', null);
                                    $set('from_warehouse_name', null);
                                    $set('max_quantity', 0);
                                    $set('unit_cost', null);
                                }
                            }),

                        // ── Destination Warehouse ──
                        Select::make('to_warehouse_id')
                            ->label('Destination Warehouse')
                            ->options(
                                fn () => InventoryWarehouse::where('is_active', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-building-library')
                            ->placeholder('Select destination...')
                            ->live()
                            ->helperText('Target warehouse for the transferred stock.')
                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                $fromId = $get('from_warehouse_id');
                                if ($fromId && $state && $fromId == $state) {
                                    $set('to_warehouse_id', null);
                                    Notification::make()
                                        ->title('Invalid Destination')
                                        ->body('Source and destination warehouses cannot be the same.')
                                        ->danger()
                                        ->send();
                                }
                            })
                            ->rules([
                                fn (Get $get) => static function (string $attribute, mixed $value, \Closure $fail) use ($get): void {
                                    $fromId = $get('from_warehouse_id');
                                    if ($fromId && $value && $fromId == $value) {
                                        $fail('Destination warehouse cannot be the same as the source warehouse.');
                                    }
                                },
                            ]),

                        // ── Transfer Quantity ──
                        TextInput::make('quantity')
                            ->label('Transfer Quantity')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->minValue(1)
                            ->maxValue(fn (Get $get): int => (int) ($get('max_quantity') ?? 0))
                            ->suffix('units')
                            ->prefixIcon('heroicon-o-hashtag')
                            ->placeholder(fn (Get $get): string => 'Max: '.($get('max_quantity') ?? 0))
                            ->disabled(fn (Get $get): bool => blank($get('inventory_stock_id')))
                            ->helperText(fn (Get $get): string => blank($get('inventory_stock_id'))
                                ? 'Select a source stock first.'
                                : "Maximum available: {$get('max_quantity')} units"
                            )
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                $unitCost = floatval($get('unit_cost') ?? 0);
                                $qty = (int) ($state ?? 0);
                                if ($unitCost > 0 && $qty > 0) {
                                    $set('transfer_value', round($unitCost * $qty, 2));
                                }
                            }),

                        // ── Transfer Value (Computed) ──
                        TextInput::make('transfer_value')
                            ->label('Transfer Value')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->prefix(config('ims.finance.currency', 'AFN'))
                            ->prefixIcon('heroicon-o-calculator')
                            ->placeholder('0.00')
                            ->helperText('Auto-calculated: Quantity × Unit Cost.'),

                        // ── Transfer Reason ──
                        Textarea::make('reason')
                            ->label('Transfer Reason')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull()
                            ->placeholder('Explain why this stock is being transferred between warehouses...')
                            ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/1000')
                            ->helperText('Required for audit trail and inventory reconciliation.'),

                        // ── Expected Delivery ──
                        DatePicker::make('expected_delivery_date')
                            ->label('Expected Delivery Date')
                            ->nullable()
                            ->native(false)
                            ->prefixIcon('heroicon-o-calendar')
                            ->minDate(now())
                            ->helperText('Estimated arrival at destination warehouse.'),

                        // ── Carrier ──
                        TextInput::make('carrier')
                            ->label('Carrier / Shipper')
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-truck')
                            ->placeholder('DHL Express, Internal Transport...')
                            ->datalist([
                                'Internal Transport',
                                'DHL Express',
                                'FedEx',
                                'UPS',
                                'Local Courier',
                                'Employee Pickup',
                            ])
                            ->helperText('Shipping method or carrier name.'),

                        // ── Tracking Number ──
                        TextInput::make('tracking_number')
                            ->label('Tracking Number')
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-qr-code')
                            ->placeholder('Optional shipment tracking ID')
                            ->helperText('Carrier tracking reference for shipment visibility.')
                            ->hidden(fn (Get $get): bool => ! in_array($get('carrier'), ['DHL Express', 'FedEx', 'UPS', 'Local Courier'])
                            ),

                        // ── Transfer Cost ──
                        TextInput::make('transfer_cost')
                            ->label('Transfer Cost')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', 'AFN'))
                            ->prefixIcon('heroicon-o-currency-dollar')
                            ->placeholder('0.00')
                            ->helperText('Shipping, handling, and logistics costs.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ── Hidden Fields ──
                Hidden::make('asset_type_id')
                    ->dehydrated()
                    ->required(),

                Hidden::make('from_warehouse_id')
                    ->dehydrated()
                    ->required(),

                Hidden::make('from_warehouse_name')
                    ->dehydrated(false),

                Hidden::make('max_quantity')
                    ->dehydrated(false)
                    ->default(0),

                Hidden::make('unit_cost')
                    ->dehydrated(false),

                Hidden::make('requested_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated()
                    ->required(),
                //                Section::make('Transfer Information')
                //                    ->schema([
                //                        Select::make('asset_type_id')
                //                            ->label('Source Stock')
                //                            ->options(function () {
                //                                return \App\Models\V1\InventoryStock::with('assetType', 'warehouse')
                //                                    ->get()
                //                                    ->mapWithKeys(fn($stock) => [
                //                                        $stock->id => "{$stock->assetType->name} - {$stock->warehouse->name} (Available: {$stock->quantity_available})"
                //                                    ]);
                //                            })
                //                            ->required()
                //                            ->searchable()
                //                            ->reactive()
                //                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                //                                $stock = \App\Models\V1\InventoryStock::find($state);
                //                                if ($stock) {
                //                                    $set('asset_type_id', $stock->asset_type_id);
                //                                    $set('from_warehouse_id', $stock->warehouse_id);
                //                                    $set('max_quantity', $stock->quantity_available);
                //                                }
                //                            }),
                //                        Hidden::make('asset_type_id'),
                //                        Hidden::make('from_warehouse_id'),
                //                        Select::make('to_warehouse_id')
                //                            ->label('Destination Warehouse')
                //                            ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                //                            ->required()
                //                            ->searchable()
                //                            ->reactive()
                //                            ->rule(function (callable $get) {
                //                                $fromId = $get('from_warehouse_id');
                //                                $toId = $get('to_warehouse_id');
                //                                if ($fromId && $toId && $fromId === $toId) {
                //                                    return 'Destination warehouse cannot be the same as source warehouse.';
                //                                }
                //                                return null;
                //                            }),
                //                        TextInput::make('quantity')
                //                            ->label('Transfer Quantity')
                //                            ->numeric()
                //                            ->required()
                //                            ->minValue(1)
                //                            ->maxLength(fn (callable $get) => $get('max_quantity') ?? 999999)
                //                            ->helperText(fn (callable $get) => "Maximum available: {$get('max_quantity')}"),
                //                        Textarea::make('reason')
                //                            ->required()
                //                            ->rows(3),
                //                        DatePicker::make('expected_delivery_date')
                //                            ->label('Expected Delivery Date')
                //                            ->nullable()
                //                            ->helperText('Estimated date when items will arrive at destination warehouse'),
                //                        TextInput::make('carrier')
                //                            ->label('Carrier / Shipper')
                //                            ->maxLength(255),
                //                        TextInput::make('tracking_number')
                //                            ->maxLength(255),
                //                        TextInput::make('transfer_cost')
                //                            ->label('Transfer Cost')
                //                            ->numeric()
                //                            ->prefix('AFN'),
                //                    ])->columns(2)
                //                ->columnSpanFull(),
                //                Hidden::make('requested_by')->dehydrateStateUsing(fn () => auth()->user()->id),
            ]);
    }
}
