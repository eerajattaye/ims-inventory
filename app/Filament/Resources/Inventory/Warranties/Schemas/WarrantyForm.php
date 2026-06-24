<?php

namespace App\Filament\Resources\Inventory\Warranties\Schemas;

use App\Enums\V1\WarrantyCoverageLevel;
use App\Enums\V1\WarrantyStatus;
use App\Enums\V1\WarrantyType;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater\TableColumn;

class WarrantyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Warranty Information')
                        ->description('Core warranty registration and coverage details.')
                        ->icon('heroicon-o-shield-check')
                        ->compact()
                        ->schema([
                            Select::make('asset_id')
                                ->label('Asset')
                                ->relationship(
                                    name: 'asset',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn($query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->required()
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-server')
                                ->placeholder('Select asset...')
                                ->live()
                                ->helperText('Asset covered by this warranty.')
                                ->afterStateUpdated(function (Set $set, $state) {
                                    if (!$state)
                                        return;
                                    $asset = \App\Models\V1\Asset::with('vendor')->find($state);
                                    if ($asset?->vendor_id) {
                                        $set('vendor_id', $asset->vendor_id);
                                    }
                                    // Auto-suggest warranty number from asset tag
                                    if ($asset?->asset_tag) {
                                        $set('warranty_number', 'WAR-' . $asset->asset_tag . '-' . now()->format('Y'));
                                    }
                                }),

                            // ── Vendor ──
                            Select::make('vendor_id')
                                ->label('Vendor / Provider')
                                ->relationship(
                                    name: 'vendor',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn($query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-building-storefront')
                                ->placeholder('Select vendor...')
                                ->helperText('Warranty provider or manufacturer.'),

                            // ── Warranty Number ──
                            TextInput::make('warranty_number')
                                ->label('Warranty Number')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(100)
                                ->prefixIcon('heroicon-o-hashtag')
                                ->placeholder('WAR-2026-0001')
                                ->autocomplete(false)
                                ->helperText('Unique warranty reference. Auto-suggested from asset tag.')
                                ->hint(fn($state): string => is_string($state) ? strlen($state) . '/100' : '0/100'),

                            // ── Warranty Type ──
                            Select::make('type')
                                ->label('Warranty Type')
                                ->options(WarrantyType::class)
                                ->enum(WarrantyType::class)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-tag')
                                ->placeholder('Select type...')
                                ->helperText('Manufacturer, extended, or third-party warranty.'),

                            // ── Coverage Level ──
                            Select::make('coverage_level')
                                ->label('Coverage Level')
                                ->options(WarrantyCoverageLevel::class)
                                ->enum(WarrantyCoverageLevel::class)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-shield-check')
                                ->placeholder('Select level...')
                                ->helperText('Scope of coverage: parts, labor, on-site, etc.'),

                            // ── Status ──
                            Select::make('status')
                                ->label('Warranty Status')
                                ->options(WarrantyStatus::class)
                                ->enum(WarrantyStatus::class)
                                ->default(WarrantyStatus::ACTIVE)
                                ->native(false)
                                ->prefixIcon('heroicon-o-signal')
                                ->disabledOn('edit')
                                ->helperText('Locked after creation. Use status actions to change.'),
                        ])
                        ->columns(2),

                    Section::make('Warranty Duration & Cost')
                        ->description('Coverage timeline and financial information.')
                        ->icon('heroicon-o-calendar-days')
                        ->compact()
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // ── Start Date ──
                                    DatePicker::make('start_date')
                                        ->label('Start Date')
                                        ->required()
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-play')
                                        ->maxDate(now()->addDay())
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->helperText('Coverage begins on this date.')
                                        ->afterStateUpdated(function (Set $set, Get $get): void {
                                            $start = $get('start_date');
                                            $months = (int) ($get('duration_months') ?? 0);
                                            if ($start && $months > 0) {
                                                $set('end_date', Carbon::parse($start)->addMonths($months)->toDateString());
                                            }
                                        }),

                                    // ── End Date ──
                                    DatePicker::make('end_date')
                                        ->label('End Date')
                                        ->required()
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-clock')
                                        ->minDate(fn(Get $get) => $get('start_date'))
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->helperText('Coverage expires on this date. Must be after start.')
                                        ->afterStateUpdated(function (Set $set, Get $get): void {
                                            $start = $get('start_date');
                                            $end = $get('end_date');
                                            if ($start && $end) {
                                                $diff = Carbon::parse($start)->diffInMonths(Carbon::parse($end));
                                                $set('duration_months', max(1, $diff));
                                            }
                                        }),

                                    // ── Duration ──
                                    TextInput::make('duration_months')
                                        ->label('Duration')
                                        ->numeric()
                                        ->integer()
                                        ->required()
                                        ->minValue(1)
                                        ->maxValue(120)
                                        ->suffix('months')
                                        ->prefixIcon('heroicon-o-calendar')
                                        ->placeholder('12')
                                        ->live(onBlur: true)
                                        ->helperText('Coverage period in months. Auto-updates end date.')
                                        ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                            $start = $get('start_date');
                                            if ($start && filled($state)) {
                                                $set('end_date', Carbon::parse($start)->addMonths((int) $state)->toDateString());
                                            }
                                        }),

                                    // ── Warranty Cost ──
                                    TextInput::make('cost')
                                        ->label('Warranty Cost')
                                        ->numeric()
                                        ->minValue(0)
                                        ->step(0.01)
                                        ->prefix(config('ims.finance.currency', '$'))
                                        ->prefixIcon('heroicon-o-currency-dollar')
                                        ->placeholder('0.00')
                                        ->helperText('Purchase price of this warranty coverage.'),
                                ]),
                        ]),

                    Section::make('Coverage Details')
                        ->description('Warranty terms, covered components, and exclusions.')
                        ->icon('heroicon-o-document-check')
                        ->compact()
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            // ── Warranty Terms ──
                            KeyValue::make('terms')
                                ->label('Warranty Terms')
                                ->keyLabel('Term')
                                ->valueLabel('Details')
                                ->keyPlaceholder('e.g., Labor Coverage')
                                ->valuePlaceholder('e.g., 100% labor costs included')
                                ->addActionLabel('Add Term')
                                ->reorderable()
                                ->columnSpanFull()
                                ->helperText('Specific terms and conditions of coverage.'),

                            // ── Covered Components ──
                            Repeater::make('covered_components')
                                ->label('Covered Components')
                                ->collapsible()
                                ->cloneable()
                                ->reorderable()
                                ->reorderableWithButtons()
                                ->itemLabel(fn(array $state): ?string => $state['component'] ?? 'New Component')
                                ->addActionLabel('Add Component')
                                ->table([
                                    TableColumn::make('Component Name')
                                ])
                                ->schema([
                                    TextInput::make('component')
                                        ->label('Component Name')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('Hard Drive')
                                        ->autocomplete(false),
                                ])
                                ->columnSpanFull()
                                ->helperText('Hardware parts and systems covered by this warranty.'),

                            // ── Exclusions ──
                            Repeater::make('exclusions')
                                ->label('Warranty Exclusions')
                                ->collapsible()
                                ->collapsed()
                                ->cloneable()
                                ->reorderable()
                                ->reorderableWithButtons()
                                ->itemLabel(fn(array $state): ?string => $state['exclusion'] ?? 'New Exclusion')
                                ->addActionLabel('Add Exclusion')
                                ->table([
                                    TableColumn::make('Exclusion')
                                ])
                                ->schema([
                                    TextInput::make('exclusion')
                                        ->label('Exclusion')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('Physical Damage, Liquid Damage...')
                                        ->autocomplete(false),
                                ])
                                ->columnSpanFull()
                                ->helperText('Conditions and damages not covered by this warranty.'),
                        ]),

                    Section::make('Claim History')
                        ->description('Track warranty claims and support activities.')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->compact()
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            Repeater::make('claim_history')
                                ->label('Claims')
                                ->collapsible()
                                ->collapsed()
                                ->cloneable()
                                ->reorderable()
                                ->reorderableWithButtons()
                                ->itemLabel(fn(array $state): ?string => $state['date'] ?? 'New Claim')
                                ->addActionLabel('Add Claim')
                                ->schema([
                                    // ── Claim Date ──
                                    DatePicker::make('date')
                                        ->label('Claim Date')
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-calendar')
                                        ->maxDate(now())
                                        ->placeholder(now()->format('Y-m-d'))
                                        ->helperText('When the claim was filed.'),

                                    // ── Issue Description ──
                                    TextInput::make('description')
                                        ->label('Issue Description')
                                        ->maxLength(500)
                                        ->placeholder('Battery replacement request')
                                        ->autocomplete(false)
                                        ->helperText('Brief description of the issue.'),

                                    // ── Claim Status ──
                                    Select::make('status')
                                        ->label('Claim Status')
                                        ->options([
                                            'pending' => 'Pending',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'resolved' => 'Resolved',
                                            'closed' => 'Closed',
                                        ])
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-signal')
                                        ->placeholder('Select status...')
                                        ->helperText('Current state of this claim.'),
                                ])
                                ->columnSpanFull()
                                ->helperText('Historical record of all warranty claims.'),
                        ]),
                ])
                    ->columnSpan(8),

                Group::make([
                    Section::make('Support Contact')
                        ->description('Vendor or support provider contact details.')
                        ->icon('heroicon-o-phone')
                        ->compact()
                        ->schema([
                            // ── Support Contact Name ──
                            TextInput::make('support_contact')
                                ->label('Contact Name')
                                ->maxLength(200)
                                ->prefixIcon('heroicon-o-user')
                                ->placeholder('John Doe')
                                ->helperText('Primary support representative.'),

                            // ── Support Phone ──
                            TextInput::make('support_phone')
                                ->label('Support Phone')
                                ->tel()
                                ->maxLength(30)
                                ->prefixIcon('heroicon-o-phone')
                                ->placeholder('+1 555 123 4567')
                                ->helperText('Direct support hotline.'),

                            // ── Support Email ──
                            TextInput::make('support_email')
                                ->label('Support Email')
                                ->email()
                                ->maxLength(100)
                                ->prefixIcon('heroicon-o-envelope')
                                ->placeholder('support@vendor.com')
                                ->helperText('Support ticket email address.'),
                        ]),

                    Section::make('Automation')
                        ->description('Automatic renewal configuration.')
                        ->icon('heroicon-o-arrow-path')
                        ->compact()
                        ->schema([
                            Toggle::make('auto_renew')
                                ->label('Enable Auto Renew')
                                ->default(false)
                                ->inline(false)
                                ->onIcon('heroicon-o-check-circle')
                                ->offIcon('heroicon-o-x-circle')
                                ->onColor('success')
                                ->offColor('danger')
                                ->helperText('Automatically renew this warranty before expiration.')
                                ->hint(fn(Get $get): string => $get('auto_renew') ? 'Will auto-renew' : 'Manual renewal'),
                        ]),
                ])
                    ->columnSpan(4),
                //                Group::make([
//                        Section::make('Warranty Information')
//                            ->description('Core warranty registration and coverage details.')
//                            ->icon('heroicon-o-shield-check')
//                            ->schema([
//                                Select::make('asset_id')
//                                    ->relationship('asset', 'name')
//                                    ->label('Asset')
//                                    ->required()
//                                    ->searchable()
//                                    ->preload()
//                                    ->native(false),
//                                Select::make('vendor_id')
//                                    ->relationship('vendor', 'name')
//                                    ->label('Vendor')
//                                    ->searchable()
//                                    ->preload()
//                                    ->native(false)
//                                    ->placeholder('Select Vendor'),
//                                TextInput::make('warranty_number')
//                                    ->label('Warranty Number')
//                                    ->unique(ignoreRecord: true)
//                                    ->maxLength(100)
//                                    ->placeholder('WAR-2026-0001'),
//                                Select::make('type')
//                                    ->label('Warranty Type')
//                                    ->options(WarrantyType::class)
//                                    ->required()
//                                    ->native(false),
//                                Select::make('coverage_level')
//                                    ->label('Coverage Level')
//                                    ->options(WarrantyCoverageLevel::class)
//                                    ->required()
//                                    ->native(false),
//                                Select::make('status')
//                                    ->label('Warranty Status')
//                                    ->options(WarrantyStatus::class)
//                                    ->default(WarrantyStatus::ACTIVE)
//                                    ->native(false)
//                                    ->disabledOn('edit'),
//                            ])
//                            ->columns(2),
//
//                        Section::make('Warranty Duration & Cost')
//                            ->description('Coverage timeline and financial information.')
//                            ->icon('heroicon-o-calendar-days')
//                            ->schema([
//                                Grid::make(2)->schema([
//                                    DatePicker::make('start_date')
//                                        ->label('Start Date')
//                                        ->required()
//                                        ->native(false)
//                                        ->reactive()
//                                        ->afterStateUpdated(function (callable $set, callable $get): void {
//                                            $start = $get('start_date');
//                                            $months = $get('duration_months');
//                                            if ($start && $months) {
//                                                $set(
//                                                    'end_date',
//                                                    Carbon::parse($start)
//                                                        ->addMonths($months)
//                                                        ->toDateString()
//                                                );
//                                            }
//                                        }),
//
//                                    DatePicker::make('end_date')
//                                        ->label('End Date')
//                                        ->required()
//                                        ->native(false)
//                                        ->reactive()
//                                        ->afterStateUpdated(function (callable $set, callable $get): void {
//                                            $start = $get('start_date');
//                                            $end = $get('end_date');
//                                            if ($start && $end) {
//                                                $set(
//                                                    'duration_months',
//                                                    Carbon::parse($start)
//                                                        ->diffInMonths(Carbon::parse($end))
//                                                );
//                                            }
//                                        }),
//                                    TextInput::make('duration_months')
//                                        ->label('Duration')
//                                        ->numeric()
//                                        ->required()
//                                        ->minValue(1)
//                                        ->suffix('Months'),
//                                    TextInput::make('cost')
//                                        ->label('Warranty Cost')
//                                        ->numeric()
//                                        ->prefix(config('ims.finance.currency'))
//                                        ->placeholder('0.00'),
//                                ]),
//                            ]),
//
//                        Section::make('Coverage Details')
//                            ->description('Warranty terms, covered components, and exclusions.')
//                            ->icon('heroicon-o-document-check')
//                            ->collapsible()
//                            ->schema([
//                                KeyValue::make('terms')
//                                    ->label('Warranty Terms')
//                                    ->keyLabel('Term')
//                                    ->valueLabel('Details')
//                                    ->addActionLabel('Add Term')
//                                    ->columnSpanFull(),
//                                Repeater::make('covered_components')
//                                    ->label('Covered Components')
//                                    ->table([
//                                        Repeater\TableColumn::make('Component Name')
//                                    ])
//                                    ->collapsible()
//                                    ->cloneable()
//                                    ->itemLabel(
//                                        fn(array $state): ?string => $state['component'] ?? 'Component'
//                                    )
//                                    ->schema([
//                                        TextInput::make('component')
//                                            ->required()
//                                            ->placeholder('Hard Drive'),
//
//                                    ]),
//
//                                Repeater::make('exclusions')
//                                    ->label('Warranty Exclusions')
//                                    ->collapsible()
//                                    ->cloneable()
//                                    ->table([
//                                        Repeater\TableColumn::make('Exclusion')
//                                    ])
//                                    ->itemLabel(fn(array $state): ?string => $state['exclusion'] ?? 'Exclusion')
//                                    ->schema([
//                                        TextInput::make('exclusion')
//                                            ->required()
//                                            ->placeholder('Physical Damage'),
//                                    ]),
//                            ]),
//
//                        Section::make('Claim History')
//                            ->description('Track warranty claims and support activities.')
//                            ->icon('heroicon-o-clipboard-document-list')
//                            ->collapsible()
//                            ->schema([
//                                Repeater::make('claim_history')
//                                    ->collapsible()
//                                    ->cloneable()
//                                    ->table([
//                                        Repeater\TableColumn::make('Date'),
//                                        Repeater\TableColumn::make('Description'),
//                                        Repeater\TableColumn::make('Status')
//                                    ])
//                                    ->schema([
//                                        TextInput::make('date')
//                                            ->label('Claim Date')
//                                            ->placeholder('2026-05-18'),
//                                        TextInput::make('description')
//                                            ->label('Issue Description')
//                                            ->placeholder('Battery replacement request'),
//                                        TextInput::make('status')
//                                            ->label('Claim Status')
//                                            ->placeholder('Approved'),
//                                    ]),
//                            ]),
//                    ])
//                    ->columnSpan(8),
//                Group::make([
//                        Section::make('Support Contact')
//                            ->description('Vendor or support provider contact details.')
//                            ->icon('heroicon-o-phone')
//                            ->schema([
//                                TextInput::make('support_contact')
//                                    ->label('Support Contact')
//                                    ->maxLength(200)
//                                    ->placeholder('John Doe'),
//
//                                TextInput::make('support_phone')
//                                    ->label('Support Phone')
//                                    ->tel()
//                                    ->maxLength(30)
//                                    ->placeholder('+1 555 123 4567'),
//
//                                TextInput::make('support_email')
//                                    ->label('Support Email')
//                                    ->email()
//                                    ->maxLength(100)
//                                    ->placeholder('support@vendor.com'),
//
//                            ]),
//
//                        Section::make('Automation')
//                            ->description('Automatic renewal configuration.')
//                            ->icon('heroicon-o-arrow-path')
//                            ->schema([
//                                Toggle::make('auto_renew')
//                                    ->label('Enable Auto Renew')
//                                    ->default(false)
//                                    ->helperText('Automatically renew this warranty before expiration.'),
//                            ]),
//                    ])
//                    ->columnSpan(4),
            ])->columns(12);
    }
}
