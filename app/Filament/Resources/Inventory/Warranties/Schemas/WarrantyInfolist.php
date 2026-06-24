<?php

namespace App\Filament\Resources\Inventory\Warranties\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Str;

class WarrantyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    // ═════════════════════════════════════════════════════
                    // WARRANTY OVERVIEW
                    // ═════════════════════════════════════════════════════
                    Section::make('Warranty Overview')
                        ->description('Core warranty registration and coverage information.')
                        ->icon('heroicon-o-shield-check')
                        ->collapsible()
                        ->compact()
                        ->schema([
                            // ── Asset ──
                            TextEntry::make('asset.name')
                                ->label('Covered Asset')
                                ->icon('heroicon-o-server')
                                ->iconColor('primary')
                                ->weight(FontWeight::SemiBold)
                                // ->url(fn($record) => $record->asset ? route('filament.admin.resources.assets.view', $record->asset) : null)
                                ->openUrlInNewTab()
                                ->placeholder('—'),

                            // ── Vendor ──
                            TextEntry::make('vendor.name')
                                ->label('Warranty Provider')
                                ->icon('heroicon-o-building-storefront')
                                ->iconColor('warning')
                                // ->url(fn($record) => $record->vendor ? route('filament.admin.resources.vendors.view', $record->vendor) : null)
                                ->openUrlInNewTab()
                                ->placeholder('—'),

                            // ── Warranty Number ──
                            TextEntry::make('warranty_number')
                                ->label('Warranty Number')
                                ->copyable()
                                ->icon('heroicon-o-qr-code')
                                ->iconColor('success')
                                ->weight(FontWeight::Bold)
                                ->fontFamily('mono')
                                ->tooltip('Click to copy')
                                ->placeholder('—'),

                            // ── Warranty Type ──
                            TextEntry::make('type')
                                ->label('Warranty Type')
                                ->badge()
                                ->color('primary')
                                ->icon('heroicon-o-tag')
                            // ->formatStateUsing(fn($state) => str($state)->headline())
                            ,

                            // ── Coverage Level ──
                            TextEntry::make('coverage_level')
                                ->label('Coverage Level')
                                ->badge()
                                ->formatStateUsing(fn($state) => Str::ucwords($state))
                                ->color(fn($state) => match ($state?->value ?? $state) {
                                    'full' => 'success',
                                    'partial' => 'warning',
                                    'parts_only' => 'info',
                                    'labor_only' => 'gray',
                                    default => 'gray',
                                })
                                ->icon(fn($state) => match ($state?->value ?? $state) {
                                    'full' => 'heroicon-o-shield-check',
                                    'partial' => 'heroicon-o-shield-exclamation',
                                    'parts_only' => 'heroicon-o-wrench',
                                    'labor_only' => 'heroicon-o-user',
                                    default => 'heroicon-o-question-mark-circle',
                                })
                            // ->formatStateUsing(fn($state) => str($state)->headline())
                            ,

                            // ── Status ──
                            TextEntry::make('status')
                                ->label('Warranty Status')
                                ->badge()
                                ->color(fn($state) => match ($state?->value ?? $state) {
                                    'active' => 'success',
                                    'expired' => 'danger',
                                    'pending' => 'warning',
                                    'cancelled' => 'gray',
                                    default => 'gray',
                                })
                                ->icon(fn($state) => match ($state?->value ?? $state) {
                                    'active' => 'heroicon-o-check-circle',
                                    'expired' => 'heroicon-o-x-circle',
                                    'pending' => 'heroicon-o-clock',
                                    'cancelled' => 'heroicon-o-no-symbol',
                                    default => 'heroicon-o-question-mark-circle',
                                })
                            // ->formatStateUsing(fn($state) => str($state)->headline())
                            ,
                        ])
                        ->columns(2)
                        ->columnSpanFull(),

                    // ═════════════════════════════════════════════════════
                    // DURATION & FINANCIAL INFORMATION
                    // ═════════════════════════════════════════════════════
                    Section::make('Duration & Financial Information')
                        ->description('Warranty period and cost details.')
                        ->icon('heroicon-o-calendar-days')
                        ->collapsible()
                        ->compact()
                        ->schema([
                            // ── Start Date ──
                            TextEntry::make('start_date')
                                ->label('Coverage Start')
                                ->date('M j, Y')
                                ->icon('heroicon-o-play')
                                ->iconColor('success')
                                ->tooltip(fn($record) => $record->start_date?->diffForHumans()),

                            // ── End Date ──
                            TextEntry::make('end_date')
                                ->label('Coverage End')
                                ->date('M j, Y')
                                ->icon('heroicon-o-clock')
                                ->iconColor(fn($record) => $record->end_date && $record->end_date->isPast() ? 'danger' : 'warning')
                                ->badge()
                                ->color(fn($record) => $record->end_date && $record->end_date->isPast() ? 'danger' : 'gray')
                                ->tooltip(fn($record) => $record->end_date?->diffForHumans()),

                            // ── Duration ──
                            TextEntry::make('duration_months')
                                ->label('Duration')
                                ->suffix(' months')
                                ->icon('heroicon-o-calendar')
                                ->formatStateUsing(fn($state) => $state ? $state . ' (' . round($state / 12, 1) . ' years)' : '—'),

                            // ── Cost ──
                            TextEntry::make('cost')
                                ->label('Warranty Cost')
                                ->money(config('ims.finance.currency', 'USD'))
                                ->icon('heroicon-o-currency-dollar')
                                ->iconColor('primary')
                                ->alignment('right'),

                            // ── Days Remaining ──
                            TextEntry::make('remaining_days')
                                ->label('Days Remaining')
                                ->state(fn($record) => $record->end_date ? round(now()->diffInDays($record->end_date, false)) : null)
                                ->badge()
                                ->color(fn($state) => match (true) {
                                    $state === null => 'gray',
                                    $state <= 0 => 'danger',
                                    $state <= 30 => 'danger',
                                    $state <= 90 => 'warning',
                                    default => 'success',
                                })
                                ->icon(fn($state) => match (true) {
                                    $state === null => 'heroicon-o-minus-circle',
                                    $state <= 0 => 'heroicon-o-x-circle',
                                    $state <= 30 => 'heroicon-o-exclamation-triangle',
                                    $state <= 90 => 'heroicon-o-clock',
                                    default => 'heroicon-o-check-circle',
                                })
                                ->formatStateUsing(fn($state) => match (true) {
                                    $state === null => 'No end date',
                                    $state < 0 => 'Expired ' . abs((int) $state) . ' days ago',
                                    $state === 0.0 => 'Expires today',
                                    default => (int) $state . ' days',
                                }),
                        ])
                        ->columns(3)
                        ->columnSpanFull(),

                    // ═════════════════════════════════════════════════════
                    // COVERAGE DETAILS
                    // ═════════════════════════════════════════════════════
                    Section::make('Coverage Details')
                        ->description('Covered items, exclusions, and warranty terms.')
                        ->icon('heroicon-o-document-check')
                        ->collapsible()
                        ->collapsed()
                        ->compact()
                        ->schema([
                            // ── Warranty Terms ──
                            KeyValueEntry::make('terms')
                                ->label('Warranty Terms')
                                ->columnSpanFull()
                                ->placeholder('No terms defined.'),

                            // ── Covered Components ──
                            RepeatableEntry::make('covered_components')
                                ->label('Covered Components')
                                ->contained(false)
                                ->schema([
                                    TextEntry::make('component')
                                        ->label('Component')
                                        ->badge()
                                        ->color('success')
                                        ->icon('heroicon-o-check-circle'),
                                ])
                                ->placeholder('No components specified.')
                                ->columnSpanFull(),

                            // ── Exclusions ──
                            RepeatableEntry::make('exclusions')
                                ->label('Warranty Exclusions')
                                ->contained(false)
                                ->schema([
                                    TextEntry::make('exclusion')
                                        ->label('Exclusion')
                                        ->badge()
                                        ->color('danger')
                                        ->icon('heroicon-o-x-circle'),
                                ])
                                ->placeholder('No exclusions specified.')
                                ->columnSpanFull(),
                        ])
                        ->columnSpanFull(),

                    // ═════════════════════════════════════════════════════
                    // CLAIM HISTORY
                    // ═════════════════════════════════════════════════════
                    Section::make('Claim History')
                        ->description('Recorded warranty claims and support requests.')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->collapsible()
                        ->collapsed()
                        ->compact()
                        ->schema([
                            RepeatableEntry::make('claim_history')
                                ->label('Claims')
                                ->contained(false)
                                ->hiddenLabel()
                                ->schema([
                                    // ── Claim Date ──
                                    TextEntry::make('date')
                                        ->label('Claim Date')
                                        ->date('M j, Y')
                                        ->icon('heroicon-o-calendar')
                                        ->weight(FontWeight::SemiBold),

                                    // ── Description ──
                                    TextEntry::make('description')
                                        ->label('Issue Description')
                                        ->placeholder('No description')
                                        ->limitList(2),

                                    // ── Status ──
                                    TextEntry::make('status')
                                        ->label('Claim Status')
                                        ->badge()
                                        ->color(fn($state) => match (strtolower($state ?? '')) {
                                            'approved', 'resolved' => 'success',
                                            'rejected', 'denied' => 'danger',
                                            'pending', 'in_review' => 'warning',
                                            'closed' => 'gray',
                                            default => 'gray',
                                        })
                                        ->icon(fn($state) => match (strtolower($state ?? '')) {
                                            'approved', 'resolved' => 'heroicon-o-check-circle',
                                            'rejected', 'denied' => 'heroicon-o-x-circle',
                                            'pending', 'in_review' => 'heroicon-o-clock',
                                            'closed' => 'heroicon-o-lock-closed',
                                            default => 'heroicon-o-question-mark-circle',
                                        })
                                    // ->formatStateUsing(fn($state) => str($state)->headline())
                                    ,
                                ])
                                ->columns(3)
                                ->placeholder('No claims recorded.')
                                ->columnSpanFull(),
                        ])
                        ->columnSpanFull(),
                ])
                    ->columnSpan(8),

                Group::make([
                    // ═════════════════════════════════════════════════════
                    // SUPPORT CONTACT
                    // ═════════════════════════════════════════════════════
                    Section::make('Support Contact')
                        ->description('Vendor support and contact details.')
                        ->icon('heroicon-o-phone')
                        ->collapsible()
                        ->compact()
                        ->schema([
                            // ── Contact Person ──
                            TextEntry::make('support_contact')
                                ->label('Contact Person')
                                ->icon('heroicon-o-user')
                                ->iconColor('primary')
                                ->placeholder('—'),

                            // ── Phone ──
                            TextEntry::make('support_phone')
                                ->label('Support Phone')
                                ->copyable()
                                ->icon('heroicon-o-device-phone-mobile')
                                ->iconColor('success')
                                ->url(fn($state) => $state ? 'tel:' . preg_replace('/[^0-9+]/', '', $state) : null)
                                ->openUrlInNewTab()
                                ->placeholder('—'),

                            // ── Email ──
                            TextEntry::make('support_email')
                                ->label('Support Email')
                                ->copyable()
                                ->icon('heroicon-o-envelope')
                                ->iconColor('info')
                                ->url(fn($state) => $state ? 'mailto:' . $state : null)
                                ->openUrlInNewTab()
                                ->placeholder('—'),
                        ])
                        ->inlineLabel(),

                    // ═════════════════════════════════════════════════════
                    // AUTOMATION
                    // ═════════════════════════════════════════════════════
                    Section::make('Automation')
                        ->description('Automatic renewal configuration.')
                        ->icon('heroicon-o-arrow-path')
                        ->collapsible()
                        ->compact()
                        ->schema([
                            IconEntry::make('auto_renew')
                                ->label('Auto Renew')
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('danger'),

                            TextEntry::make('auto_renew_status')
                                ->label('Renewal Status')
                                ->state(
                                    fn($record) => $record->auto_renew
                                    ? ($record->end_date && $record->end_date->diffInDays(now()) <= 30 ? 'Due for renewal' : 'Active')
                                    : 'Manual renewal'
                                )
                                ->badge()
                                ->color(fn($state) => match ($state) {
                                    'Due for renewal' => 'warning',
                                    'Active' => 'success',
                                    'Manual renewal' => 'gray',
                                })
                                ->visible(fn($record) => $record->auto_renew),
                        ])
                        ->inlineLabel(),

                    // ═════════════════════════════════════════════════════
                    // QUICK SUMMARY
                    // ═════════════════════════════════════════════════════
                    Section::make('Quick Summary')
                        ->description('At-a-glance warranty health.')
                        ->icon('heroicon-o-chart-bar')
                        ->collapsible()
                        ->compact()
                        ->schema([
                            // ── Days Remaining (compact view) ──
                            TextEntry::make('remaining_days_compact')
                                ->label('Status')
                                ->state(fn($record) => match (true) {
                                    !$record->end_date => 'No Expiry',
                                    $record->end_date->isPast() => 'Expired',
                                    $record->end_date->diffInDays(now()) <= 30 => 'Expiring Soon',
                                    default => 'Valid',
                                })
                                ->badge()
                                ->color(fn($state) => match ($state) {
                                    'Valid' => 'success',
                                    'Expiring Soon' => 'warning',
                                    'Expired' => 'danger',
                                    'No Expiry' => 'gray',
                                })
                                ->icon(fn($state) => match ($state) {
                                    'Valid' => 'heroicon-o-shield-check',
                                    'Expiring Soon' => 'heroicon-o-shield-exclamation',
                                    'Expired' => 'heroicon-o-shield-x-mark',
                                    'No Expiry' => 'heroicon-o-shield',
                                }),

                            // ── Coverage Progress ──
                            TextEntry::make('coverage_progress')
                                ->label('Coverage Progress')
                                ->state(
                                    fn($record) => $record->start_date && $record->end_date
                                    ? round((now()->diffInDays($record->start_date) / $record->start_date->diffInDays($record->end_date)) * 100, 1)
                                    : null
                                )
                                ->suffix('%')
                                ->icon('heroicon-o-chart-pie')
                                ->iconColor('primary')
                                ->visible(fn($record) => $record->start_date && $record->end_date && !$record->end_date->isPast()),
                        ])
                        ->inlineLabel(),
                ])
                    ->columnSpan(4),
                // Group::make([
                //     Section::make('Warranty Overview')
                //         ->description('Core warranty registration and coverage information.')
                //         ->icon('heroicon-o-shield-check')
                //         ->schema([
                //             TextEntry::make('asset.name')
                //                 ->label('Asset'),

                //             TextEntry::make('vendor.name')
                //                 ->label('Vendor')
                //                 ->placeholder('—'),

                //             TextEntry::make('warranty_number')
                //                 ->label('Warranty Number')
                //                 ->copyable(),

                //             TextEntry::make('type')
                //                 ->badge(),

                //             TextEntry::make('coverage_level')
                //                 ->label('Coverage')
                //                 ->badge()
                //                 ->formatStateUsing(fn($state) => Str::ucwords($state))
                //                 ->color(fn($state) => match ($state?->value ?? $state) {
                //                     'full' => 'success',
                //                     'partial' => 'warning',
                //                     'parts_only' => 'info',
                //                     'labor_only' => 'gray',
                //                     default => 'gray',
                //                 }),

                //             TextEntry::make('status')
                //                 ->badge()
                //                 ->color(fn($state) => match ($state?->value ?? $state) {
                //                     'active' => 'success',
                //                     'expired' => 'danger',
                //                     'pending' => 'warning',
                //                     default => 'gray',
                //                 }),
                //         ])
                //         ->columns(2),

                //     Section::make('Duration & Financial Information')
                //         ->description('Warranty period and cost details.')
                //         ->icon('heroicon-o-calendar-days')
                //         ->schema([
                //             TextEntry::make('start_date')
                //                 ->date()
                //                 ->inlineLabel(),

                //             TextEntry::make('end_date')
                //                 ->date()
                //                 ->inlineLabel(),

                //             TextEntry::make('duration_months')
                //                 ->suffix(' Months')
                //                 ->inlineLabel(),

                //             TextEntry::make('cost')
                //                 ->money(config('ims.finance.currency'))
                //                 ->inlineLabel(),
                //         ])
                //         ->columns(2),

                //     Section::make('Coverage Details')
                //         ->description('Covered items, exclusions, and warranty terms.')
                //         ->icon('heroicon-o-document-check')
                //         ->collapsible()
                //         ->schema([

                //             KeyValueEntry::make('terms')
                //                 ->label('Warranty Terms')
                //                 ->columnSpanFull(),

                //             RepeatableEntry::make('covered_components')
                //                 ->label('Covered Components')
                //                 ->table([
                //                     TableColumn::make('Component')
                //                 ])
                //                 ->schema([
                //                     TextEntry::make('component'),
                //                 ]),

                //             RepeatableEntry::make('exclusions')
                //                 ->label('Exclusions')
                //                 ->table([
                //                     TableColumn::make('Component')
                //                 ])
                //                 ->schema([
                //                     TextEntry::make('exclusion')
                //                         ->badge()
                //                         ->color('danger'),
                //                 ]),

                //         ]),

                //     Section::make('Claim History')
                //         ->description('Recorded warranty claims and support requests.')
                //         ->icon('heroicon-o-clipboard-document-list')
                //         ->collapsible()
                //         ->schema([

                //             RepeatableEntry::make('claim_history')
                //                 ->contained(false)
                //                 ->hiddenLabel()
                //                 ->table([
                //                     TableColumn::make('Date'),
                //                     TableColumn::make('Description'),
                //                     TableColumn::make('Status'),
                //                 ])
                //                 ->schema([
                //                     TextEntry::make('date'),
                //                     TextEntry::make('description'),
                //                     TextEntry::make('status')
                //                         ->badge()
                //                         ->color(fn($state) => match (strtolower($state ?? '')) {
                //                             'approved' => 'success',
                //                             'rejected' => 'danger',
                //                             'pending' => 'warning',
                //                             default => 'gray',
                //                         })->formatStateUsing(fn($state) => Str::ucwords($state)),

                //                 ])
                //                 ->columns(2),

                //         ]),
                // ])->columnSpan(8),

                // Group::make([
                //     Section::make('Support Contact')
                //         ->description('Vendor support and contact details.')
                //         ->icon('heroicon-o-phone')
                //         ->schema([
                //             TextEntry::make('support_contact')
                //                 ->label('Contact Person')
                //                 ->icon('heroicon-o-user')
                //                 ->placeholder('—'),

                //             TextEntry::make('support_phone')
                //                 ->label('Phone')
                //                 ->copyable()
                //                 ->icon('heroicon-o-device-phone-mobile')
                //                 ->placeholder('—'),

                //             TextEntry::make('support_email')
                //                 ->label('Email')
                //                 ->copyable()
                //                 ->icon('heroicon-o-envelope')
                //                 ->placeholder('—'),
                //         ])->inlineLabel(),

                //     Section::make('Automation')
                //         ->description('Automatic renewal configuration.')
                //         ->icon('heroicon-o-arrow-path')
                //         ->schema([
                //             IconEntry::make('auto_renew')
                //                 ->label('Auto Renew Enabled')
                //                 ->boolean(),
                //         ])->inlineLabel(),

                //     Section::make('Quick Summary')
                //         ->icon('heroicon-o-chart-bar')
                //         ->schema([
                //             TextEntry::make('remaining_days')
                //                 ->label('Days Remaining')
                //                 ->state(
                //                     fn($record) => $record->end_date
                //                     ? round(now()->diffInDays($record->end_date, false))
                //                     : null
                //                 )
                //                 ->badge()
                //                 ->color(fn($state) => match (true) {
                //                     $state <= 30 => 'danger',
                //                     $state <= 90 => 'warning',
                //                     default => 'success',
                //                 }),
                //         ])->inlineLabel(),
                // ])->columnSpan(4),
            ])->columns(12);
    }
}
