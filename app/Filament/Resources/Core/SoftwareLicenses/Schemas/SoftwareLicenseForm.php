<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Schemas;

use App\Enums\Icons;
use App\Enums\V1\SoftwareLicenseStatus;
use App\Enums\V1\SoftwareLicenseType;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SoftwareLicenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // SOFTWARE LICENSE INFORMATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Software License Information')
                            ->description('Core licensing details and vendor association.')
                            ->icon('heroicon-o-key')
                            ->compact()
                            ->schema([
                                // ── License Name ──
                                TextInput::make('name')
                                    ->label('License Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-document-text')
                                    ->placeholder('Office Enterprise License')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (blank($get('software_name')) && filled($state)) {
                                            // Extract software name from license name (before "License", "Enterprise", etc.)
                                            $clean = preg_replace('/\s+(License|Enterprise|Pro|Standard|Basic|Subscription)$/i', '', $state);
                                            $set('software_name', $clean);
                                        }
                                    })
                                    ->helperText('Internal name for this license record.'),

                                // ── Software Name ──
                                TextInput::make('software_name')
                                    ->label('Software Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-cube')
                                    ->placeholder('Microsoft Office')
                                    ->autocomplete(false)
                                    ->helperText('Name of the licensed software product.'),

                                // ── Version ──
                                TextInput::make('version')
                                    ->label('Version')
                                    ->maxLength(50)
                                    ->prefixIcon('heroicon-o-numbered-list')
                                    ->placeholder('2026 Enterprise')
                                    ->helperText('Software version or edition.'),

                                // ── License Type ──
                                Select::make('type')
                                    ->label('License Type')
                                    ->options(SoftwareLicenseType::class)
                                    ->enum(SoftwareLicenseType::class)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-tag')
                                    ->placeholder('Select type...')
                                    ->helperText('Determines how the license can be used and distributed.'),

                                // ── Status ──
                                Select::make('status')
                                    ->label('License Status')
                                    ->options(SoftwareLicenseStatus::class)
                                    ->enum(SoftwareLicenseStatus::class)
                                    ->default(SoftwareLicenseStatus::ACTIVE)
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-signal')
                                    ->live()
                                    ->helperText('Current state of this license.')
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if ($state === SoftwareLicenseStatus::EXPIRED) {
                                            $set('auto_renew', false);
                                        }
                                    }),

                                // ── Vendor ──
                                Select::make('vendor_id')
                                    ->label('Vendor / Reseller')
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
                                    ->helperText('Software vendor or licensing reseller.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // LICENSE LIFECYCLE & TERMS
                        // ═════════════════════════════════════════════════════
                        Section::make('License Lifecycle & Terms')
                            ->description('Validity, renewal, and contractual details.')
                            ->icon('heroicon-o-document-check')
                            ->compact()
                            ->collapsible()
                            ->schema([
                                // ── License Key ──
                                TextInput::make('license_key')
                                    ->label('License Key / Serial')
                                    ->password()
                                    ->revealable()
                                    ->maxLength(500)
                                    ->columnSpanFull()
                                    ->prefixIcon('heroicon-o-key')
                                    ->placeholder('XXXXX-XXXXX-XXXXX-XXXXX')
                                    ->autocomplete(false)
                                    ->helperText('Encrypted at rest. Click the eye icon to reveal.'),

                                // ── Purchase Date ──
                                DatePicker::make('purchase_date')
                                    ->label('Purchase Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-shopping-cart')
                                    ->maxDate(now())
                                    ->closeOnDateSelection()
                                    ->helperText('Date the license was acquired.'),

                                // ── Start Date ──
                                DatePicker::make('start_date')
                                    ->label('License Start Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-play')
                                    ->minDate(fn (Get $get) => $get('purchase_date'))
                                    ->closeOnDateSelection()
                                    ->live()
                                    ->helperText('When the license becomes active.')
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (filled($state) && blank($get('expiry_date'))) {
                                            $renewal = $get('renewal_type');
                                            $start = Carbon::parse($state);
                                            $expiry = match ($renewal) {
                                                'monthly' => $start->copy()->addMonth(),
                                                'quarterly' => $start->copy()->addMonths(3),
                                                'annual' => $start->copy()->addYear(),
                                                'biennial' => $start->copy()->addYears(2),
                                                'lifetime' => null,
                                                default => $start->copy()->addYear(),
                                            };
                                            $set('expiry_date', $expiry);
                                        }
                                    }),

                                // ── Expiry Date ──
                                DatePicker::make('expiry_date')
                                    ->label('License Expiry Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-clock')
                                    ->minDate(fn (Get $get) => $get('start_date'))
                                    ->closeOnDateSelection()
                                    ->helperText('Must be after the start date. Auto-calculated from renewal type.'),

                                // ── Renewal Type ──
                                Select::make('renewal_type')
                                    ->label('Renewal Type')
                                    ->options([
                                        'monthly' => 'Monthly',
                                        'quarterly' => 'Quarterly',
                                        'annual' => 'Annual',
                                        'biennial' => 'Biennial',
                                        'lifetime' => 'Lifetime',
                                    ])
                                    ->searchable()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-arrow-path')
                                    ->placeholder('Select renewal type...')
                                    ->live()
                                    ->helperText('Determines auto-calculated expiry date.')
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        $start = $get('start_date');
                                        if (filled($start) && $state !== 'lifetime') {
                                            $startDate = Carbon::parse($start);
                                            $expiry = match ($state) {
                                                'monthly' => $startDate->copy()->addMonth(),
                                                'quarterly' => $startDate->copy()->addMonths(3),
                                                'annual' => $startDate->copy()->addYear(),
                                                'biennial' => $startDate->copy()->addYears(2),
                                                default => $startDate->copy()->addYear(),
                                            };
                                            $set('expiry_date', $expiry);
                                        } elseif ($state === 'lifetime') {
                                            $set('expiry_date', null);
                                        }
                                    }),

                                // ── Auto Renew ──
                                Toggle::make('auto_renew')
                                    ->label('Auto-Renew')
                                    ->default(false)
                                    ->inline(false)
                                    ->onIcon(Icons::SHIELDCHECK)
                                    ->offIcon('heroicon-o-x-circle')
                                    ->disabled(fn (Get $get): bool => $get('renewal_type') === 'lifetime')
                                    ->helperText(fn (Get $get): string => $get('renewal_type') === 'lifetime'
                                        ? 'Not applicable for lifetime licenses.'
                                        : 'Automatically renew before expiry.'
                                    ),

                                // ── Support Level ──
                                Select::make('support_level')
                                    ->label('Support Level')
                                    ->options([
                                        'basic' => 'Basic',
                                        'standard' => 'Standard',
                                        'premium' => 'Premium',
                                        'enterprise' => 'Enterprise',
                                    ])
                                    ->searchable()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-shield-check')
                                    ->placeholder('Select support level...')
                                    ->helperText('Included support tier with this license.'),

                                // ── Termination Notice ──
                                TextInput::make('termination_notice_days')
                                    ->label('Termination Notice')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->maxValue(365)
                                    ->default(30)
                                    ->suffix('days')
                                    ->prefixIcon('heroicon-o-bell-alert')
                                    ->placeholder('30')
                                    ->helperText('Required notice period before cancellation. 0 = no notice required.'),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpan(8),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // LICENSE UTILIZATION
                        // ═════════════════════════════════════════════════════
                        Section::make('License Utilization')
                            ->description('Seat allocation and operational overview.')
                            ->icon('heroicon-o-users')
                            ->compact()
                            ->schema([
                                // ── Seat Utilization (Computed Display) ──
                                TextInput::make('seat_usage_percentage')
                                    ->label('Seat Utilization')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->prefixIcon('heroicon-o-chart-pie')
                                    ->suffix('%')
                                    ->placeholder('0%')
                                    ->formatStateUsing(function (Get $get) {
                                        $total = (int) $get('total_seats');
                                        $used = (int) $get('used_seats');
                                        if ($total <= 0) {
                                            return '0.00';
                                        }

                                        return number_format(($used / $total) * 100, 2);
                                    })
                                    ->helperText('Percentage of seats currently in use.'),

                                // ── Total Seats ──
                                TextInput::make('total_seats')
                                    ->label('Total Seats')
                                    ->numeric()
                                    ->integer()
                                    ->required()
                                    ->default(1)
                                    ->minValue(1)
                                    ->maxValue(999999)
                                    ->suffix('seats')
                                    ->prefixIcon('heroicon-o-users')
                                    ->live(onBlur: true)
                                    ->placeholder('1')
                                    ->helperText('Maximum number of users/devices allowed.')
                                    ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                                        $used = (int) $get('used_seats');
                                        $set('available_seats', max(0, (int) $state - $used));
                                    }),

                                // ── Used Seats ──
                                TextInput::make('used_seats')
                                    ->label('Used Seats')
                                    ->numeric()
                                    ->integer()
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->default(0)
                                    ->suffix('in use')
                                    ->prefixIcon(Icons::SHIELDCHECK)
                                    ->helperText('Calculated from active allocations.'),

                                // ── Available Seats ──
                                TextInput::make('available_seats')
                                    ->label('Available Seats')
                                    ->numeric()
                                    ->integer()
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->suffix('remaining')
                                    ->prefixIcon('heroicon-o-user-plus')
                                    ->helperText('Remaining unallocated seats.')
                                    ->hintColor(fn (Get $get): string => (int) $get('available_seats') <= 0 ? 'danger' : ((int) $get('available_seats') <= 5 ? 'warning' : 'success')
                                    ),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // FINANCIAL ALLOCATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Financial Allocation')
                            ->description('Seat pricing and total licensing cost.')
                            ->icon('heroicon-o-banknotes')
                            ->compact()
                            ->schema([
                                // ── Cost Per Seat ──
                                TextInput::make('cost_per_seat')
                                    ->label('Cost Per Seat')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix(config('ims.finance.currency', '$'))
                                    ->prefixIcon('heroicon-o-currency-dollar')
                                    ->placeholder('0.00')
                                    ->live(onBlur: true)
                                    ->helperText('Individual seat cost.')
                                    ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                        $seats = (int) $get('total_seats');
                                        if (filled($state) && $seats > 0) {
                                            $set('total_cost', round((float) $state * $seats, 2));
                                        }
                                    }),

                                // ── Total Cost ──
                                TextInput::make('total_cost')
                                    ->label('Total License Cost')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix(config('ims.finance.currency', '$'))
                                    ->prefixIcon('heroicon-o-calculator')
                                    ->placeholder('0.00')
                                    ->helperText('Auto-calculated from cost per seat × total seats.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // METADATA
                        // ═════════════════════════════════════════════════════
                        Section::make('Metadata')
                            ->description('Additional vendor or licensing metadata.')
                            ->icon('heroicon-o-circle-stack')
                            ->compact()
                            ->collapsible()
                            ->collapsed(fn ($operation) => $operation === 'edit')
                            ->schema([
                                KeyValue::make('metadata')
                                    ->label('Custom Metadata')
                                    ->keyLabel('Key')
                                    ->valueLabel('Value')
                                    ->keyPlaceholder('e.g., contract_id')
                                    ->valuePlaceholder('e.g., CONT-2026-001')
                                    ->addActionLabel('Add Metadata')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText('Custom key-value pairs for extensibility.'),
                            ]),
                    ])
                    ->columnSpan(4),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Software License Information')
                //                            ->description('Core licensing details and vendor association.')
                //                            ->icon('heroicon-o-cpu-chip')
                //                            ->schema([
                //                                TextInput::make('name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->placeholder('Office Enterprise License'),
                //                                TextInput::make('software_name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->placeholder('Microsoft Office'),
                //                                TextInput::make('version')
                //                                    ->maxLength(50)
                //                                    ->placeholder('2026 Enterprise'),
                //                                Select::make('type')
                //                                    ->options(SoftwareLicenseType::class)
                //                                    ->required()
                //                                    ->native(false),
                //                                Select::make('status')
                //                                    ->options(SoftwareLicenseStatus::class)
                //                                    ->default(SoftwareLicenseStatus::ACTIVE)
                //                                    ->native(false),
                //
                //                                Select::make('vendor_id')
                //                                    ->relationship('vendor', 'name')
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->native(false),
                //
                //                            ])
                //                            ->columns(2),
                //
                //                        Section::make('License Lifecycle & Terms')
                //                            ->description('Validity, renewal, and contractual details.')
                //                            ->icon('heroicon-o-document-text')
                //                            ->schema([
                //                                TextInput::make('license_key')
                //                                    ->password()
                //                                    ->revealable()
                //                                    ->maxLength(500)
                //                                    ->columnSpanFull(),
                //                                DatePicker::make('purchase_date')
                //                                    ->native(false),
                //                                DatePicker::make('start_date')
                //                                    ->native(false),
                //                                DatePicker::make('expiry_date')
                //                                    ->native(false)
                //                                    ->after('start_date'),
                //                                Select::make('renewal_type')
                //                                    ->options([
                //                                        'monthly' => 'Monthly',
                //                                        'quarterly' => 'Quarterly',
                //                                        'annual' => 'Annual',
                //                                        'biennial' => 'Biennial',
                //                                        'lifetime' => 'Lifetime',
                //                                    ])
                //                                    ->searchable()
                //                                    ->native(false)
                //                                    ->placeholder('Select renewal type'),
                //
                //                                Toggle::make('auto_renew')
                //                                    ->default(false)
                //                                    ->inline(false),
                //
                //                                Select::make('support_level')
                //                                    ->options([
                //                                        'basic' => 'Basic',
                //                                        'standard' => 'Standard',
                //                                        'premium' => 'Premium',
                //                                        'enterprise' => 'Enterprise',
                //                                    ])
                //                                    ->searchable()
                //                                    ->native(false)
                //                                    ->placeholder('Support level'),
                //
                //                                TextInput::make('termination_notice_days')
                //                                    ->numeric()
                //                                    ->minValue(0)
                //                                    ->placeholder('30')
                //                                    ->suffix('Days')
                //                                    ->helperText('Required notice before cancellation.'),
                //                            ])->columns(2),
                //                    ])
                //                    ->columnSpan(8),
                //
                //                Group::make()
                //                    ->schema([
                //                        Section::make('License Utilization')
                //                            ->description('Seat allocation and operational overview.')
                //                            ->icon('heroicon-o-users')
                //                            ->schema([
                //
                //                                TextEntry::make('seat_usage_percentage')
                //                                    ->label('Seat Utilization')
                //                                    ->state(function (Get $get) {
                //                                        $total = (int)
                //                                        $get('total_seats');
                //
                //                                        $used = (int)
                //                                        $get('used_seats');
                //
                //                                        if ($total <= 0) {
                //                                            return '0%';
                //                                        }
                //                                        return round(($used / $total) * 100, 2) . '%';
                //                                    }),
                //
                //                                TextInput::make('total_seats')
                //                                    ->numeric()
                //                                    ->required()
                //                                    ->default(1)
                //                                    ->minValue(1)
                //                                    ->live(onBlur: true)
                //                                    ->suffix('Seats')
                //                                    ->afterStateUpdated(
                //                                        function ($state, Set $set, Get $get): void {
                //                                            $used = (int)
                //                                            $get('used_seats');
                //                                            $set('available_seats', max(0, $state - $used)
                //                                            );
                //                                        }
                //                                    ),
                //
                //                                TextInput::make('used_seats')
                //                                    ->numeric()
                //                                    ->disabled()
                //                                    ->dehydrated(false)
                //                                    ->default(0)
                //                                    ->suffix('In Use')
                //                                    ->helperText(
                //                                        'Calculated from allocations.'
                //                                    ),
                //
                //                                TextInput::make('available_seats')
                //                                    ->numeric()
                //                                    ->disabled()
                //                                    ->dehydrated(false)
                //                                    ->suffix('Remaining'),
                //                            ])
                //                            ->columns(2),
                //
                //                        Section::make('Financial Allocation')
                //                            ->description('Seat pricing and total licensing cost.')
                //                            ->icon('heroicon-o-banknotes')
                //                            ->schema([
                //                                TextInput::make('cost_per_seat')
                //                                    ->numeric()
                //                                    ->prefix(
                //                                        config('ims.finance.currency')
                //                                    )
                //                                    ->placeholder('0.00')
                //                                    ->live(onBlur: true),
                //
                //                                TextInput::make('total_cost')
                //                                    ->numeric()
                //                                    ->prefix(
                //                                        config('ims.finance.currency')
                //                                    )
                //                                    ->placeholder('0.00'),
                //
                //                            ])
                //                            ->columns(2),
                //
                //                        Section::make('Metadata')
                //                            ->description('Additional vendor or licensing metadata.')
                //                            ->icon('heroicon-o-circle-stack')
                //                            ->collapsible()
                //                            ->collapsed()
                //                            ->schema([
                //                                KeyValue::make('metadata')
                //                                    ->columnSpanFull(),
                //                            ]),
                //                    ])
                //                    ->columnSpan(4)
            ])->columns(12);
    }
}
