<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Schemas;

use App\Enums\Icons;
use Devletes\FilamentProgressBar\Infolists\Components\ProgressBarEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class SoftwareLicenseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Software License Overview')
                    ->description('Core software licensing information and vendor association.')
                    ->icon(Icons::CPU)
                    ->schema([
                        TextEntry::make('name')
                            ->label('License Name')
                            ->weight('semibold'),
                        TextEntry::make('software_name')->label('Software'),
                        TextEntry::make('version')
                            ->label('Version')
                            ->placeholder('N/A'),
                        TextEntry::make('type')
                            ->label('License Type')
                            ->badge(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge(),
                        TextEntry::make('vendor.name')
                            ->label('Vendor')
                            ->placeholder('No Vendor Assigned')
                            ->icon(Icons::OFFICE),
                        TextEntry::make('license_key')
                            ->label('License Key')
                            ->copyable()
                            ->copyMessage('License key copied')
                            ->badge()
                            ->color('gray')
                            ->icon('heroicon-o-key'),
                    ])->inlineLabel(),

                Section::make('Seat Allocation & Financials')
                    ->description('License seat consumption and financial overview.')
                    ->icon(Icons::USERS)
                    ->schema([
                        TextEntry::make('total_seats')
                            ->label('Total Seats')
                            ->suffix(' Seats'),
                        TextEntry::make('used_seats')
                            ->label('Used Seats')
                            ->badge()
                            ->color('warning')
                            ->suffix(' In Use'),
                        TextEntry::make('available_seats')
                            ->label('Available Seats')
                            ->color(fn ($state) => $state > 0 ? 'success' : 'danger')
                            ->suffix(' Remaining'),
                        //                        ProgressBarEntry::make('seat_usage_percentage')
                        //                            ->label('Seat Utilization')
                        //                            ->state(fn($record) => [
                        //                                'progress' => $record->used_seats,
                        //                                'total' => $record->total_seats
                        //                            ])
                        //                            ->thresholdDirection('descending')
                        //                            ->warningThreshold(40)   // ≥ 40% → warning
                        //                            ->dangerThreshold(20)   // ≥ 20% → danger
                        //                        ,
                        TextEntry::make('seat_usage_percentage')
                            ->label('Seat Utilization')
                            ->getStateUsing(function ($record) {
                                if ($record->total_seats <= 0) {
                                    return '0%';
                                }

                                return round(($record->used_seats / $record->total_seats) * 100, 2).'%';
                            })
                            ->color(function ($state) {
                                $value = (float) str_replace('%', '', $state);

                                return match (true) {
                                    $value >= 90 => 'danger',
                                    $value >= 70 => 'warning',
                                    default => 'success',
                                };
                            }),

                        TextEntry::make('cost_per_seat')
                            ->label('Cost Per Seat')
                            ->money(config('ims.finance.currency')),
                        TextEntry::make('total_cost')
                            ->label('Total License Cost')
                            ->money(config('ims.finance.currency'))
                            ->weight(FontWeight::SemiBold),
                    ])->inlineLabel(),

                Section::make('Lifecycle & Renewal')
                    ->description('License validity timeline and renewal configuration.')
                    ->icon(Icons::CALENDAR)
                    ->schema([
                        TextEntry::make('purchase_date')
                            ->label('Purchase Date')
                            ->date(config('ims.dateTimeFormat')),
                        TextEntry::make('start_date')
                            ->label('Start Date')
                            ->date(),
                        TextEntry::make('expiry_date')
                            ->label('Expiry Date')
                            ->date()
                            ->color(fn ($state) => $state && now()->gt($state) ? 'danger' : 'success'),
                        TextEntry::make('renewal_type')
                            ->label('Renewal Type')
                            ->placeholder('N/A')
                            ->badge()
                            ->color('gray'),
                        IconEntry::make('auto_renew')
                            ->label('Auto Renew')
                            ->boolean(),
                    ])->inlineLabel(),

                Section::make('Active License Allocations')
                    ->description('Assets and users currently consuming license seats.')
                    ->icon('heroicon-o-link')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('allocations')
                            ->hiddenLabel()
                            ->table([
                                RepeatableEntry\TableColumn::make('Allocated At'),
                                RepeatableEntry\TableColumn::make('Assigned Asset'),
                                RepeatableEntry\TableColumn::make('Assigned User'),
                                RepeatableEntry\TableColumn::make('Status'),
                            ])
                            ->schema([
                                TextEntry::make('allocated_at')
                                    ->dateTime(config('ims.dateTimeFormat')),
                                TextEntry::make('asset.name')
                                    ->placeholder('No Asset')
                                    ->icon('heroicon-o-computer-desktop'),
                                TextEntry::make('user.name')
                                    ->placeholder('No User')
                                    ->icon(Icons::USER),
                                TextEntry::make('status')->badge(),
                            ]),
                    ]),

                Section::make('Terms & Additional Metadata')
                    ->description('License terms, operational metadata, and supplementary information.')
                    ->icon('heroicon-o-document-check')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('metadata')
                            ->label('Metadata')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
