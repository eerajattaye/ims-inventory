<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Schemas;

use App\Enums\Icons;
use App\Filament\Resources\System\Vendors\VendorResource;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProcurementOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Order Overview')
                        ->description('General procurement order information and delivery tracking.')
                        ->icon('heroicon-o-shopping-cart')
                        ->schema([
                            TextEntry::make('order_number')
                                ->label('Order Number')
                                ->badge()
                                ->color('gray')
                                ->icon('heroicon-o-hashtag'),
                            TextEntry::make('type')->label('Order Type')->badge(),
                            TextEntry::make('status')->label('Order Status')->badge(),
                            TextEntry::make('vendor.name')
                                ->label('Vendor')
                                ->icon(Icons::OFFICE)
                                ->placeholder('No Vendor Assigned')
                                ->url(fn($record) => VendorResource::getUrl('view', ['record' => $record->vendor])),
                            TextEntry::make('order_date')
                                ->label('Order Date')
                                ->date(),
                            TextEntry::make('expected_delivery_date')
                                ->label('Expected Delivery')
                                ->date(),
                            TextEntry::make('actual_delivery_date')
                                ->label('Actual Delivery')
                                ->date()
                                ->placeholder('Pending Delivery')
                        ])->inlineLabel(),
                    Section::make('Procurement Items')
                        ->description('Assets and quantities included in this procurement order.')
                        ->icon('heroicon-o-archive-box')
                        ->schema([
                            RepeatableEntry::make('items')
                                ->hiddenLabel()
                                ->table([
                                    TableColumn::make('Asset Type'),
                                    TableColumn::make('Ordered'),
                                    TableColumn::make('Received'),
                                    TableColumn::make('Unit Cost'),
                                ])
                                ->schema([
                                    TextEntry::make('assetType.name')
                                        ->label('Asset Type')
                                        ->weight('semibold'),
                                    TextEntry::make('quantity_ordered')
                                        ->label('Ordered')
                                        ->badge()
                                        ->color('primary')
                                        ->suffix(' Units'),
                                    TextEntry::make('quantity_received')
                                        ->label('Received')
                                        ->badge()
                                        ->color(
                                            fn($state, $record) =>
                                            $state >= $record->quantity_ordered
                                            ? 'success'
                                            : 'warning'
                                        )
                                        ->suffix(' Units'),
                                    TextEntry::make('unit_cost')
                                        ->label('Unit Cost')
                                        ->money(config('ims.finance.currency'))
                                        ->badge()
                                        ->color('gray'),
                                    TextEntry::make('total_cost')
                                        ->label('Total Cost')
                                        ->money(config('ims.finance.currency'))
                                        ->badge()
                                        ->color('success'),

                                ])
                                ->columns(1)
                                ->columnSpanFull(),

                        ]),

                ]),
                Group::make()->schema([
                    Section::make('Financial Summary')
                        ->description('Procurement costs, taxes, and payment currency.')
                        ->icon('heroicon-o-banknotes')
                        ->inlineLabel()
                        ->schema([
                            TextEntry::make('subtotal')
                                ->label('Subtotal')
                                ->money(config('ims.finance.currency')),
                            TextEntry::make('tax_amount')
                                ->label('Tax Amount')
                                ->money(config('ims.finance.currency')),
                            TextEntry::make('shipping_cost')
                                ->label('Shipping Cost')
                                ->money(config('ims.finance.currency')),
                            TextEntry::make('total_cost')
                                ->label('Total Cost')
                                ->money(config('ims.finance.currency')),
                            TextEntry::make('currency')->label('Currency')->badge()->color('primary'),
                        ]),
                    Section::make('Additional Information')
                        ->description('Payment terms, shipping information, and internal notes.')
                        ->icon('heroicon-o-document-text')
                        ->collapsible()
                        ->schema([
                            KeyValueEntry::make('payment_terms')
                                ->label('Payment Terms')
                                ->columnSpanFull(),
                            KeyValueEntry::make('shipping_info')
                                ->label('Shipping Information')
                                ->columnSpanFull(),
                            TextEntry::make('notes')
                                ->label('Internal Notes')
                                ->markdown()
                                ->placeholder('No additional notes provided.')
                                ->columnSpanFull(),
                        ]),
                ]),






            ]);
    }
}
