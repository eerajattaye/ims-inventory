<?php

namespace App\Filament\Resources\System\Vendors\Schemas;

use App\Enums\Icons;
use App\Models\V1\Vendor;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class VendorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Vendor Overview')
                            ->description('General vendor information and classification.')
                            ->icon(Icons::OFFICE)
                            ->compact()
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Vendor Name')
                                    ->weight('semibold'),
                                TextEntry::make('code')
                                    ->label('Vendor Code')
                                    ->badge()
                                    ->color('gray'),
                                TextEntry::make('tax_id')
                                    ->label('Tax ID / VAT')
                                    ->placeholder('Not Provided')
                                    ->icon('heroicon-o-identification'),
                                TextEntry::make('vendor_tier')
                                    ->label('Vendor Tier')
                                    ->badge(),
                                IconEntry::make('is_active')
                                    ->label('Status')
                                    ->boolean(),
                            ])->inlineLabel(),
                        Section::make('Contract Details')
                            ->description('Contract timeline, value, and agreement information.')
                            ->icon(Icons::DOCUMENT)
                            ->schema([
                                TextEntry::make('contract_start_date')
                                    ->label('Start Date')
                                    ->date()
                                    ->icon('heroicon-o-calendar')
                                    ->inlineLabel(),
                                TextEntry::make('contract_end_date')
                                    ->label('End Date')
                                    ->date()
                                    ->icon('heroicon-o-calendar-days')
                                    ->inlineLabel(),
                                KeyValueEntry::make('contract_details')
                                    ->label('Contract Terms')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Group::make()
                    ->schema([
                        //                    Section::make('Performance Evaluation')
//                        ->description('Vendor performance assessment and rating.')
//                        ->icon('heroicon-o-chart-bar-square')
//                        ->schema([
//                            TextEntry::make('performance_rating')
//                                ->label('Performance Rating')
//                                ->suffix('/100')
//                                ->inlineLabel()
//                                ->badge()
//                                ->color(fn(?int $state): string => match (true) {
//                                    $state >= 90 => 'success',
//                                    $state >= 70 => 'warning',
//                                    default => 'danger',
//                                })
//                                ->icon('heroicon-o-star'),
//                        ])
//                        ->collapsible(),
                        Section::make('Address Information')
                            ->description('Vendor physical and mailing address details.')
                            ->icon('heroicon-o-map-pin')
                            ->collapsible()
                            ->compact()
                            ->schema([
                                KeyValueEntry::make('address')
                                    ->hiddenLabel()
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Contact Information')
                            ->description('Communication and support contact details.')
                            ->icon('heroicon-o-phone')
                            ->collapsible()
                            ->compact()
                            ->schema([
                                KeyValueEntry::make('contact_info')
                                    ->hiddenLabel()
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Related Operational Data')
                            ->description('Associated procurement and asset statistics.')
                            ->icon('heroicon-o-circle-stack')
                            ->compact()
                            ->inlineLabel()
                            ->schema([
                                TextEntry::make('assets_count')
                                    ->label('Assets')
                                    ->state(fn(Vendor $record) => $record->assets()->count())
                                    ->badge()
                                    ->color('primary')
                                    ->icon('heroicon-o-computer-desktop'),
                                TextEntry::make('procurement_orders_count')
                                    ->label('Procurement Orders')
                                    ->state(fn(Vendor $record) => $record->procurementOrders()->count())
                                    ->badge()
                                    ->color('warning')
                                    ->icon('heroicon-o-shopping-cart'),
                            ]),
                    ]),

            ]);
    }
}
