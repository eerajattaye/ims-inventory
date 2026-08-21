<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Schemas;

use App\Enums\Icons;
use App\Enums\V1\ProcurementOrderStatus;
use App\Enums\V1\ProcurementOrderType;
use App\Models\V1\AssetType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProcurementOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Information')
                    ->description('General procurement order details and vendor information.')
                    ->icon('heroicon-o-shopping-cart')
                    ->compact()
                    ->schema([
                        // ── Order Number ──
                        TextInput::make('order_number')
                            ->label('Order Number')
                            ->disabled()
                            ->dehydrated(false)
                            ->maxLength(50)
                            ->prefixIcon('heroicon-o-hashtag')
                            ->placeholder('Generated when saved')
                            ->helperText('Generated atomically when the order is created.'),

                        Grid::make(2)
                            ->schema([
                                // ── Order Type ──
                                Select::make('type')
                                    ->label('Order Type')
                                    ->options(ProcurementOrderType::class)
                                    ->enum(ProcurementOrderType::class)
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-tag')
                                    ->placeholder('Select type...')
                                    ->helperText('Purchase order, blanket order, or emergency procurement.'),

                                // ── Order Status ──
                                Select::make('status')
                                    ->label('Order Status')
                                    ->options(ProcurementOrderStatus::class)
                                    ->enum(ProcurementOrderStatus::class)
                                    ->default(ProcurementOrderStatus::DRAFT)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-signal')
                                    ->helperText('Use the Submit, Approve, Order, and Receive actions to change status.'),

                                // ── Vendor ──
                                Select::make('vendor_id')
                                    ->label('Vendor / Supplier')
                                    ->relationship(
                                        name: 'vendor',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-building-storefront')
                                    ->placeholder('Select vendor...')
                                    ->helperText('Approved vendor for this procurement.'),

                                // ── Order Date ──
                                DatePicker::make('order_date')
                                    ->label('Order Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-calendar')
                                    ->maxDate(now())
                                    ->closeOnDateSelection()
                                    ->default(now())
                                    ->helperText('Date the order was placed.'),

                                // ── Expected Delivery ──
                                DatePicker::make('expected_delivery_date')
                                    ->label('Expected Delivery')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-clock')
                                    ->minDate(fn (Get $get) => $get('order_date'))
                                    ->closeOnDateSelection()
                                    ->helperText('Estimated arrival date. Must be on or after order date.'),

                                // ── Actual Delivery ──
                                DatePicker::make('actual_delivery_date')
                                    ->label('Actual Delivery')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-check-circle')
                                    ->minDate(fn (Get $get) => $get('order_date'))
                                    ->maxDate(now()->addDay())
                                    ->closeOnDateSelection()
                                    ->helperText('Recorded when goods are received. Auto-set on status change to Delivered.'),
                            ]),

                        // ── Default Receiving Warehouse ──
                        Select::make('default_warehouse_id')
                            ->label('Default Receiving Warehouse')
                            ->relationship(
                                name: 'defaultWarehouse',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-building-library')
                            ->placeholder('Select warehouse...')
                            ->required()
                            ->helperText('Primary warehouse where items will be received.'),
                    ]),

                Section::make('Financial Summary')
                    ->description('Procurement cost calculation and currency information.')
                    ->icon('heroicon-o-banknotes')
                    ->compact()
                    ->columns(2)
                    ->schema([
                        // ── Subtotal ──
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', '$'))
                            ->prefixIcon('heroicon-o-calculator')
                            ->default(0)
                            ->placeholder('0.00')
                            ->live(onBlur: true)
                            ->helperText('Sum of all line items before taxes and shipping.')
                            ->afterStateUpdated(
                                fn (Set $set, Get $get) => self::recalculateTotal($set, $get)
                            ),

                        // ── Tax Amount ──
                        TextInput::make('tax_amount')
                            ->label('Tax Amount')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', '$'))
                            ->prefixIcon('heroicon-o-receipt-percent')
                            ->default(0)
                            ->placeholder('0.00')
                            ->live(onBlur: true)
                            ->helperText('Applicable taxes (VAT, GST, etc.).')
                            ->afterStateUpdated(
                                fn (Set $set, Get $get) => self::recalculateTotal($set, $get)
                            ),

                        // ── Shipping Cost ──
                        TextInput::make('shipping_cost')
                            ->label('Shipping Cost')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', '$'))
                            ->prefixIcon('heroicon-o-truck')
                            ->default(0)
                            ->placeholder('0.00')
                            ->live(onBlur: true)
                            ->helperText('Freight, handling, and delivery charges.')
                            ->afterStateUpdated(
                                fn (Set $set, Get $get) => self::recalculateTotal($set, $get)
                            ),

                        // ── Total Cost ──
                        TextInput::make('total_cost')
                            ->label('Total Cost')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix(config('ims.finance.currency', '$'))
                            ->prefixIcon('heroicon-o-currency-dollar')
                            ->disabled()
                            ->dehydrated(true)
                            ->placeholder('0.00')
                            ->helperText('Auto-calculated: Subtotal + Tax + Shipping.'),

                        // ── Currency ──
                        TextInput::make('currency')
                            ->label('Currency Code')
                            ->default(config('ims.finance.currency_code', 'AFN'))
                            ->maxLength(3)
                            ->prefixIcon('heroicon-o-globe-alt')
                            ->placeholder('AFN')
                            ->datalist(['AFN', 'USD', 'EUR', 'GBP', 'PKR', 'INR'])
                            ->helperText('ISO 4217 currency code (3 letters).'),
                    ]),

                Section::make('Order Items')
                    ->description('Assets and quantities included in this procurement order.')
                    ->icon('heroicon-o-archive-box')
                    ->compact()
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->label('Line Items')
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->itemLabel(
                                fn (array $state): ?string => $state['asset_type_id']
                                    ? AssetType::find($state['asset_type_id'])?->name
                                    : 'New Item'
                            )
                            ->addActionLabel('Add Line Item')
                            ->schema([
                                // ── Item Details ──
                                Section::make('Item Details')
                                    ->compact()
                                    ->columns(2)
                                    ->schema([
                                        // ── Asset Type ──
                                        Select::make('asset_type_id')
                                            ->label('Asset Type')
                                            ->options(
                                                fn () => AssetType::where('is_active', true)
                                                    ->orderBy('name')
                                                    ->pluck('name', 'id')
                                            )
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->native(false)
                                            ->prefixIcon('heroicon-o-cube')
                                            ->placeholder('Select asset type...')
                                            ->columnSpanFull()
                                            ->live()
                                            ->helperText('Type of asset being procured.')
                                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                                $assetType = AssetType::find($state);
                                                if ($assetType) {
                                                    if ($assetType->default_purchase_cost) {
                                                        $set('unit_cost', $assetType->default_purchase_cost);
                                                    }
                                                    if ($assetType->default_warehouse_id) {
                                                        $set('requested_for_location_id', $assetType->default_warehouse_id);
                                                    }
                                                    self::recalculateItemTotal($set, $get);
                                                }
                                            }),

                                        // ── Quantity Ordered ──
                                        TextInput::make('quantity_ordered')
                                            ->label('Quantity Ordered')
                                            ->numeric()
                                            ->integer()
                                            ->required()
                                            ->minValue(1)
                                            ->maxValue(99999)
                                            ->default(1)
                                            ->suffix('units')
                                            ->prefixIcon('heroicon-o-hashtag')
                                            ->placeholder('1')
                                            ->live(onBlur: true)
                                            ->helperText('Number of units to procure.')
                                            ->afterStateUpdated(
                                                fn (Set $set, Get $get) => self::recalculateItemTotal($set, $get)
                                            ),

                                        // ── Unit Cost ──
                                        TextInput::make('unit_cost')
                                            ->label('Unit Cost')
                                            ->numeric()
                                            ->minValue(0)
                                            ->step(0.01)
                                            ->required()
                                            ->prefix(config('ims.finance.currency', '$'))
                                            ->prefixIcon('heroicon-o-currency-dollar')
                                            ->placeholder('0.00')
                                            ->live(onBlur: true)
                                            ->helperText('Cost per individual unit.')
                                            ->afterStateUpdated(
                                                fn (Set $set, Get $get) => self::recalculateItemTotal($set, $get)
                                            ),

                                        // ── Total Cost ──
                                        TextInput::make('total_cost')
                                            ->label('Line Total')
                                            ->numeric()
                                            ->minValue(0)
                                            ->step(0.01)
                                            ->prefix(config('ims.finance.currency', '$'))
                                            ->prefixIcon('heroicon-o-calculator')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->placeholder('0.00')
                                            ->helperText('Auto-calculated: Qty × Unit Cost.'),

                                        // ── Quantity Received ──
                                        TextInput::make('quantity_received')
                                            ->label('Qty Received')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(0)
                                            ->default(0)
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->suffix('units')
                                            ->prefixIcon('heroicon-o-inbox-arrow-down')
                                            ->helperText('Updated during goods receipt.'),

                                        // ── Department ──
                                        Select::make('requested_for_department_id')
                                            ->label('Requesting Department')
                                            ->relationship(
                                                name: 'requestedForDepartment',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->native(false)
                                            ->prefixIcon('heroicon-o-building-office')
                                            ->placeholder('Select department...'),

                                        // ── Location ──
                                        Select::make('requested_for_location_id')
                                            ->label('Final Destination')
                                            ->relationship(
                                                name: 'requestedForLocation',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->native(false)
                                            ->prefixIcon('heroicon-o-map-pin')
                                            ->placeholder('Select location...'),
                                    ]),

                                // ── Specifications & Notes ──
                                Section::make('Specifications & Notes')
                                    ->compact()
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        KeyValue::make('specifications')
                                            ->label('Technical Specifications')
                                            ->keyLabel('Specification')
                                            ->valueLabel('Value')
                                            ->keyPlaceholder('e.g., Color')
                                            ->valuePlaceholder('e.g., Space Gray')
                                            ->addActionLabel('Add Specification')
                                            ->reorderable()
                                            ->columnSpanFull()
                                            ->helperText('Specific requirements for this line item.'),

                                        Textarea::make('notes')
                                            ->label('Item Notes')
                                            ->rows(3)
                                            ->maxLength(1000)
                                            ->placeholder('Additional procurement notes for this item...')
                                            ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/1000')
                                            ->helperText('Special instructions or vendor requirements.'),
                                    ]),
                            ])
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                                $data['total_cost'] = round(
                                    ($data['quantity_ordered'] ?? 0) * ($data['unit_cost'] ?? 0),
                                    2
                                );

                                return $data;
                            })
                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data): array {
                                $data['total_cost'] = round(
                                    ($data['quantity_ordered'] ?? 0) * ($data['unit_cost'] ?? 0),
                                    2
                                );

                                return $data;
                            })
                            ->columnSpanFull()
                            ->helperText('Add all assets to be procured. Line totals auto-calculate.'),
                    ]),

                // ═════════════════════════════════════════════════════
                // ADDITIONAL INFORMATION
                // ═════════════════════════════════════════════════════
                Section::make('Additional Information')
                    ->description('Procurement terms, shipping details, approvals, and notes.')
                    ->icon('heroicon-o-document-text')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn ($operation) => $operation === 'edit')
                    ->schema([
                        // ── Payment Terms ──
                        KeyValue::make('payment_terms')
                            ->label('Payment Terms')
                            ->keyLabel('Term')
                            ->valueLabel('Value')
                            ->keyPlaceholder('e.g., Net 30')
                            ->valuePlaceholder('e.g., Payment due within 30 days')
                            ->addActionLabel('Add Payment Term')
                            ->reorderable()
                            ->helperText('Payment schedule, methods, and conditions.'),

                        // ── Shipping Info ──
                        KeyValue::make('shipping_info')
                            ->label('Shipping Information')
                            ->keyLabel('Field')
                            ->valueLabel('Value')
                            ->keyPlaceholder('e.g., Carrier')
                            ->valuePlaceholder('e.g., DHL Express')
                            ->addActionLabel('Add Shipping Info')
                            ->reorderable()
                            ->helperText('Carrier, service level, and delivery instructions.'),

                        // ── Internal Notes ──
                        Textarea::make('notes')
                            ->label('Internal Notes')
                            ->rows(4)
                            ->maxLength(2000)
                            ->columnSpanFull()
                            ->placeholder('Internal procurement notes, approval comments, or special instructions...')
                            ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/2000')
                            ->helperText('Not visible to vendors. For internal team use only.'),

                        // ── Approval History ──
                        KeyValue::make('approval_history')
                            ->label('Approval History')
                            ->keyLabel('Stage')
                            ->valueLabel('Details')
                            ->keyPlaceholder('e.g., Manager Review')
                            ->valuePlaceholder('e.g., Approved by John Doe on 2026-01-15')
                            ->addActionLabel('Add Approval Entry')
                            ->reorderable()
                            ->columnSpanFull()
                            ->helperText('Audit trail of approvals and rejections.'),
                    ]),
                //                Section::make('Order Information')
                //                    ->description('General procurement order details and vendor information.')
                //                    ->icon(Icons::CART)
                //                    ->schema([
                //                        TextInput::make('order_number')
                //                            ->label('Order Number')
                //                            ->required()
                //                            ->unique(ignoreRecord: true)
                //                            ->maxLength(50)
                //                            ->placeholder('PO-2026-0001'),
                //                        Grid::make(2)->schema([
                //                            Select::make('type')
                //                                ->label('Order Type')
                //                                ->options(ProcurementOrderType::class)
                //                                ->required()
                //                                ->searchable(),
                //                            Select::make('status')
                //                                ->label('Order Status')
                //                                ->options(ProcurementOrderStatus::class)
                //                                ->default(ProcurementOrderStatus::DRAFT)
                //                                ->required(),
                //                            Select::make('vendor_id')
                //                                ->relationship('vendor', 'name')
                //                                ->label('Vendor')
                //                                ->searchable()
                //                                ->preload()
                //                                ->placeholder('Select Vendor'),
                //
                //                            DatePicker::make('order_date')
                //                                ->label('Order Date')
                //                                ->native(false),
                //                            DatePicker::make('expected_delivery_date')
                //                                ->label('Expected Delivery Date')
                //                                ->native(false),
                //                            DatePicker::make('actual_delivery_date')
                //                                ->label('Actual Delivery Date')
                //                                ->native(false),
                //                        ]),
                //
                //                        Select::make('default_warehouse_id')
                //                            ->label('Default Receiving Warehouse')
                //                            ->relationship('defaultWarehouse', 'name')
                //                            ->searchable()
                //                            ->preload()
                //                            ->required(),
                //                    ]),
                //
                //                Section::make('Financial Summary')
                //                    ->description('Procurement cost calculation and currency information.')
                //                    ->icon('heroicon-o-banknotes')
                //                    ->columns(2)
                //                    ->schema([
                //                        TextInput::make('subtotal')
                //                            ->label('Subtotal')
                //                            ->numeric()
                //                            ->prefix(config('ims.finance.currency'))
                //                            ->default(0)
                //                            ->reactive()
                //                            ->helperText('Total before taxes and shipping')
                //                            ->afterStateUpdated(
                //                                fn($state, callable $set, callable $get) => self::recalculateTotal($set, $get)
                //                            ),
                //
                //                        TextInput::make('tax_amount')
                //                            ->label('Tax Amount')
                //                            ->numeric()
                //                            ->prefix(config('ims.finance.currency'))
                //                            ->default(0)
                //                            ->reactive()
                //                            ->afterStateUpdated(
                //                                fn($state, callable $set, callable $get) => self::recalculateTotal($set, $get)
                //                            ),
                //                        TextInput::make('shipping_cost')
                //                            ->label('Shipping Cost')
                //                            ->numeric()
                //                            ->prefix(config('ims.finance.currency'))
                //                            ->default(0)
                //                            ->reactive()
                //                            ->afterStateUpdated(
                //                                fn($state, callable $set, callable $get) => self::recalculateTotal($set, $get)
                //                            ),
                //                        TextInput::make('total_cost')
                //                            ->label('Total Cost')
                //                            ->numeric()
                //                            ->prefix(config('ims.finance.currency'))
                //                            ->disabled()
                //                            ->dehydrated(true)
                //                            ->helperText('Automatically calculated'),
                //                        TextInput::make('currency')
                //                            ->label('Currency')
                //                            ->default('AFN')
                //                            ->maxLength(3)
                //                            ->placeholder('AFN'),
                //                    ]),
                //
                //                Section::make('Order Items')
                //                    ->description('Assets and quantities included in this procurement order.')
                //                    ->icon('heroicon-o-archive-box')
                //                    ->schema([
                //                        Repeater::make('items')
                //                            ->relationship('items')
                //                            ->collapsible()
                //                            ->cloneable()
                //                            ->reorderable()
                //                            ->itemLabel(
                //                                fn(array $state): ?string => $state['asset_type_id']
                //                                    ? AssetType::find($state['asset_type_id'])?->name
                //                                    : 'New Item'
                //                            )
                //                            ->schema([
                //                                Section::make('Item Details')
                //                                    ->columns(2)
                //                                    ->schema([
                //                                        Select::make('asset_type_id')
                //                                            ->label('Asset Type')
                //                                            ->options(
                //                                                AssetType::where('is_active', true)
                //                                                    ->pluck('name', 'id')
                //                                            )
                //                                            ->required()
                //                                            ->searchable()
                //                                            ->preload()
                //                                            ->reactive()
                //                                            ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                //                                                $assetType = AssetType::find($state);
                //                                                if ($assetType && $assetType->default_purchase_cost) {
                //                                                    $set('unit_cost', $assetType->default_purchase_cost);
                //                                                    self::recalculateItemTotal($set, $get);
                //                                                }
                //                                            })->columnSpanFull(),
                //
                //                                        TextInput::make('quantity_ordered')
                //                                            ->label('Quantity Ordered')
                //                                            ->numeric()
                //                                            ->required()
                //                                            ->minValue(1)
                //                                            ->default(1)
                //                                            ->suffix('Units')
                //                                            ->reactive()
                //                                            ->afterStateUpdated(
                //                                                fn(Set $set, Get $get) => self::recalculateItemTotal($set, $get)
                //                                            ),
                //                                        TextInput::make('unit_cost')
                //                                            ->label('Unit Cost')
                //                                            ->numeric()
                //                                            ->required()
                //                                            ->prefix(config('ims.finance.currency'))
                //                                            ->reactive()
                //                                            ->afterStateUpdated(
                //                                                fn(Set $set, Get $get) => self::recalculateItemTotal($set, $get)
                //                                            ),
                //                                        TextInput::make('total_cost')
                //                                            ->label('Total Cost')
                //                                            ->numeric()
                //                                            ->prefix(config('ims.finance.currency'))
                //                                            ->disabled()
                //                                            ->dehydrated(true),
                //                                        TextInput::make('quantity_received')
                //                                            ->label('Quantity Received')
                //                                            ->numeric()
                //                                            ->default(0)
                //                                            ->disabled()
                //                                            ->dehydrated(false)
                //                                            ->suffix('Units'),
                //                                        Select::make('requested_for_department_id')
                //                                            ->relationship('requestedForDepartment', 'name')
                //                                            ->label('Department')
                //                                            ->searchable()
                //                                            ->preload()
                //                                            ->native(false),
                //                                        Select::make('requested_for_location_id')
                //                                            ->relationship('requestedForLocation', 'name')
                //                                            ->label('Location')
                //                                            ->searchable()
                //                                            ->preload()
                //                                            ->native(false),
                //                                    ]),
                //
                //                                Section::make('Specifications & Notes')
                //                                    ->collapsible()
                //                                    ->schema([
                //                                        KeyValue::make('specifications')
                //                                            ->keyLabel('Specification')
                //                                            ->valueLabel('Value')
                //                                            ->addActionLabel('Add Specification')
                //                                            ->reorderable()
                //                                            ->columnSpanFull(),
                //                                        Textarea::make('notes')
                //                                            ->label('Notes')
                //                                            ->rows(3)
                //                                            ->placeholder('Additional procurement notes...'),
                //                                    ]),
                //                            ])
                //                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                //                                $data['total_cost'] =
                //                                    ($data['quantity_ordered'] ?? 0)
                //                                    * ($data['unit_cost'] ?? 0);
                //
                //                                return $data;
                //                            })
                //                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data): array {
                //                                $data['total_cost'] =
                //                                    ($data['quantity_ordered'] ?? 0)
                //                                    * ($data['unit_cost'] ?? 0);
                //                                return $data;
                //                            })
                //                            ->columnSpanFull(),
                //                    ]),
                //
                //                Section::make('Additional Information')
                //                    ->description('Procurement terms, shipping details, approvals, and notes.')
                //                    ->icon('heroicon-o-document-text')
                //                    ->collapsible()
                //                    ->schema([
                //                        KeyValue::make('payment_terms')
                //                            ->keyLabel('Term')
                //                            ->valueLabel('Value')
                //                            ->addActionLabel('Add Payment Term'),
                //                        KeyValue::make('shipping_info')
                //                            ->keyLabel('Field')
                //                            ->valueLabel('Value')
                //                            ->addActionLabel('Add Shipping Info'),
                //                        Textarea::make('notes')
                //                            ->label('Internal Notes')
                //                            ->rows(4)
                //                            ->columnSpanFull(),
                //                        KeyValue::make('approval_history')
                //                            ->keyLabel('Stage')
                //                            ->valueLabel('Details')
                //                            ->addActionLabel('Add Approval Entry')
                //                            ->columnSpanFull(),
                //                    ]),

            ]);
    }

    protected static function recalculateTotal(callable $set, callable $get): void
    {
        $subtotal = (float) $get('subtotal');
        $tax = (float) $get('tax_amount');
        $shipping = (float) $get('shipping_cost');
        $set('total_cost', $subtotal + $tax + $shipping);
    }

    protected static function recalculateItemTotal(callable $set, callable $get): void
    {
        $qty = (float) $get('quantity_ordered');
        $unit = (float) $get('unit_cost');
        $set('total_cost', $qty * $unit);
    }
}
