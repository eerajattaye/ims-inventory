<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Schemas;

use App\Enums\V1\MaintenanceStatus;
use App\Enums\V1\MaintenanceType;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MaintenanceRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Maintenance Overview')
                        ->description('Core maintenance request and operational details.')
                        ->icon('heroicon-o-wrench-screwdriver')
                        ->compact()
                        ->schema([
                            // ── Asset ──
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
                                ->helperText('Asset requiring maintenance.')
                                ->afterStateUpdated(function (Set $set, $state) {
                                    if (!$state) return;
                                    $asset = \App\Models\V1\Asset::with('location')->find($state);
                                    if ($asset?->location_id) {
                                        $set('location_id', $asset->location_id);
                                    }
                                    // Auto-suggest next maintenance from asset template
                                    if ($asset?->template?->default_maintenance_interval_days) {
                                        $set('next_maintenance_date', now()->addDays($asset->template->default_maintenance_interval_days));
                                    }
                                }),

                            // ── Related Work Order ──
                            Select::make('work_order_id')
                                ->label('Related Work Order')
                                ->relationship(
                                    name: 'workOrder',
                                    titleAttribute: 'work_order_number',
                                    modifyQueryUsing: fn($query) => $query
                                        ->whereIn('status', ['open', 'in_progress', 'on_hold'])
                                        ->orderBy('work_order_number')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-clipboard-document-list')
                                ->placeholder('Optional — link to existing work order')
                                ->helperText('Link this maintenance to an open work order.'),

                            // ── Maintenance Type ──
                            Select::make('type')
                                ->label('Maintenance Type')
                                ->options(MaintenanceType::class)
                                ->enum(MaintenanceType::class)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-tag')
                                ->placeholder('Select type...')
                                ->helperText('Preventive, corrective, predictive, or emergency.'),

                            // ── Status ──
                            Select::make('status')
                                ->label('Current Status')
                                ->options(MaintenanceStatus::class)
                                ->enum(MaintenanceStatus::class)
                                ->default(MaintenanceStatus::SCHEDULED)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-signal')
                                ->live()
                                ->helperText('Current state of this maintenance record.')
                                ->afterStateUpdated(function (Set $set, $state) {
                                    match ($state->value ?? $state) {
                                        'in_progress', MaintenanceStatus::IN_PROGRESS => $set('started_at', now()),
                                        'completed', MaintenanceStatus::COMPLETED => $set('completed_at', now()),
                                        default => null,
                                    };
                                }),

                            // ── Description ──
                            RichEditor::make('description')
                                ->label('Maintenance Description')
                                ->required()
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'underline',
                                    'bulletList',
                                    'orderedList',
                                    'h2',
                                    'h3',
                                    'blockquote',
                                    'link',
                                ])
                                ->columnSpanFull()
                                ->placeholder('Describe the maintenance requirement, symptoms observed, or scope of work...')
                                ->helperText('Detailed description for technicians and audit trail.'),
                        ])
                        ->columns(2),

                    Section::make('Scheduling & Timeline')
                        ->description('Maintenance timing, execution, and downtime tracking.')
                        ->icon('heroicon-o-calendar-days')
                        ->compact()
                        ->schema([
                            // ── Scheduled At ──
                            DateTimePicker::make('scheduled_at')
                                ->label('Scheduled At')
                                ->seconds(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-calendar')
                                ->minDate(now())
                                ->helperText('When maintenance is planned to begin.'),

                            // ── Started At ──
                            DateTimePicker::make('started_at')
                                ->label('Started At')
                                ->seconds(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-play')
                                ->maxDate(now()->addMinutes(5))
                                ->helperText('When work actually began. Auto-set on status change.'),

                            // ── Completed At ──
                            DateTimePicker::make('completed_at')
                                ->label('Completed At')
                                ->seconds(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-check-circle')
                                ->minDate(fn(Get $get) => $get('started_at'))
                                ->helperText('When work was finished. Must be after started at.'),

                            // ── Next Maintenance Date ──
                            DatePicker::make('next_maintenance_date')
                                ->label('Next Maintenance Due')
                                ->native(false)
                                ->prefixIcon('heroicon-o-arrow-path')
                                ->minDate(fn(Get $get) => $get('completed_at') ?? now())
                                ->helperText('Recommended follow-up maintenance date. Auto-suggested from asset template.'),

                            // ── Downtime ──
                            TextInput::make('downtime_minutes')
                                ->label('Downtime')
                                ->numeric()
                                ->integer()
                                ->default(0)
                                ->minValue(0)
                                ->maxValue(10080) // 1 week
                                ->suffix('min')
                                ->prefixIcon('heroicon-o-clock')
                                ->placeholder('0')
                                ->live(onBlur: true)
                                ->helperText('Asset unavailability in minutes. Auto-calculates from started/completed if left at 0.')
                                ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                    if ((int) $state === 0) {
                                        $started = $get('started_at');
                                        $completed = $get('completed_at');
                                        if (filled($started) && filled($completed)) {
                                            $minutes = \Carbon\Carbon::parse($started)->diffInMinutes(\Carbon\Carbon::parse($completed));
                                            $set('downtime_minutes', max(0, $minutes));
                                        }
                                    }
                                }),
                        ])
                        ->columns(2),
                ]),

                Group::make([
                    Section::make('Personnel & Vendor')
                        ->description('Technician and external vendor involvement.')
                        ->icon('heroicon-o-users')
                        ->compact()
                        ->schema([
                            // ── Performed By ──
                            Select::make('performed_by')
                                ->label('Performed By')
                                ->options(
                                    fn() => \App\Models\User::orderBy('name')
                                        ->pluck('name', 'id')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-user-circle')
                                ->placeholder('Select technician...')
                                ->helperText('Internal technician who performed the work.'),

                            // ── Vendor ──
                            Select::make('vendor_id')
                                ->label('External Vendor')
                                ->relationship(
                                    name: 'vendor',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn($query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-building-storefront')
                                ->placeholder('Optional — external service provider')
                                ->helperText('Third-party vendor if work was outsourced.'),
                        ])
                        ->columns(1),

                    Section::make('Financial Summary')
                        ->description('Maintenance costs and budget tracking.')
                        ->icon('heroicon-o-banknotes')
                        ->compact()
                        ->schema([
                            // ── Total Cost ──
                            TextInput::make('total_cost')
                                ->label('Total Cost')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->prefix(config('ims.finance.currency', '$'))
                                ->prefixIcon('heroicon-o-currency-dollar')
                                ->default(0)
                                ->placeholder('0.00')
                                ->live(onBlur: true)
                                ->helperText('Sum of all cost entries below. Auto-calculates from parts and labor.')
                                ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                    // Auto-calculate from costs keyvalue if total is 0
                                    if ((float) $state === 0.0) {
                                        $costs = $get('costs') ?? [];
                                        $sum = collect($costs)->sum(fn($v) => floatval($v));
                                        if ($sum > 0) {
                                            $set('total_cost', round($sum, 2));
                                        }
                                    }
                                }),

                            // ── Cost Breakdown ──
                            KeyValue::make('costs')
                                ->label('Cost Breakdown')
                                ->keyLabel('Cost Type')
                                ->valueLabel('Amount')
                                ->keyPlaceholder('e.g., Labor')
                                ->valuePlaceholder('e.g., 150.00')
                                ->addActionLabel('Add Cost')
                                ->reorderable()
                                ->live()
                                ->helperText('Itemized costs. Total auto-sums to Total Cost.')
                                ->afterStateUpdated(function (Set $set, Get $get): void {
                                    $costs = $get('costs') ?? [];
                                    $sum = collect($costs)->sum(fn($v) => floatval($v));
                                    $set('total_cost', round($sum, 2));
                                }),
                        ]),
                ]),


                Section::make('Technical Findings')
                    ->description('Inspection results, diagnostics, and performed actions.')
                    ->icon('heroicon-o-cpu-chip')
                    ->compact()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                // ── Findings ──
                                Textarea::make('findings')
                                    ->label('Findings & Diagnosis')
                                    ->rows(6)
                                    ->autosize()
                                    ->maxLength(5000)
                                    ->placeholder('Document findings, identified issues, error codes, and observations...')
                                    ->hint(fn($state): string => (is_string($state) ? strlen($state) : 0) . '/5000')
                                    ->helperText('What was discovered during inspection.'),

                                // ── Actions Taken ──
                                Textarea::make('actions_taken')
                                    ->label('Actions Taken')
                                    ->rows(6)
                                    ->autosize()
                                    ->maxLength(5000)
                                    ->placeholder('Describe maintenance steps, corrective actions, and resolutions...')
                                    ->hint(fn($state): string => (is_string($state) ? strlen($state) : 0) . '/5000')
                                    ->helperText('Step-by-step record of work performed.'),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('Replaced Parts')
                    ->description('Hardware and components replaced during maintenance.')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->schema([
                        Repeater::make('parts_replaced')
                            ->label('Replacement Parts')
                            ->hiddenLabel()
                            ->collapsible()
                            ->collapsed()
                            ->cloneable()
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->addActionLabel('Add Replacement Part')
                            ->itemLabel(fn(array $state): ?string => $state['part_name'] ?? 'New Part')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        // ── Part Name ──
                                        TextInput::make('part_name')
                                            ->label('Part Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Power Supply Unit 750W')
                                            ->autocomplete(false),

                                        // ── Part Number ──
                                        TextInput::make('part_number')
                                            ->label('Part Number')
                                            ->maxLength(100)
                                            ->placeholder('PSU-750-80P')
                                            ->autocomplete(false),

                                        // ── Quantity ──
                                        TextInput::make('quantity')
                                            ->label('Quantity')
                                            ->numeric()
                                            ->integer()
                                            ->default(1)
                                            ->minValue(1)
                                            ->maxValue(9999)
                                            ->suffix('units')
                                            ->placeholder('1'),

                                        // ── Cost ──
                                        TextInput::make('cost')
                                            ->label('Unit Cost')
                                            ->numeric()
                                            ->minValue(0)
                                            ->step(0.01)
                                            ->prefix(config('ims.finance.currency', '$'))
                                            ->prefixIcon('heroicon-o-currency-dollar')
                                            ->placeholder('0.00')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Set $set, Get $get): void {
                                                $qty = (int) ($get('quantity') ?? 1);
                                                $cost = floatval($get('cost') ?? 0);
                                                $set('line_total', round($qty * $cost, 2));
                                            }),

                                        // ── Line Total (Computed) ──
                                        TextInput::make('line_total')
                                            ->label('Line Total')
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->prefix(config('ims.finance.currency', '$'))
                                            ->placeholder('0.00'),
                                    ]),
                            ])
                            ->columnSpanFull()
                            ->helperText('Track all components replaced during this maintenance session.'),
                    ])
                    ->columnSpanFull(),

                Section::make('Checklist & Attachments')
                    ->description('Verification checklist results and attached records.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->schema([
                        // ── Checklist Results ──
                        KeyValue::make('checklist_results')
                            ->label('Verification Checklist')
                            ->keyLabel('Checklist Item')
                            ->valueLabel('Result')
                            ->keyPlaceholder('e.g., Visual Inspection')
                            ->valuePlaceholder('e.g., Pass / Fail / N/A')
                            ->addActionLabel('Add Checklist Item')
                            ->reorderable()
                            ->helperText('Standard maintenance verification steps.'),

                        // ── Attachments ──
                        KeyValue::make('attachments')
                            ->label('Document References')
                            ->keyLabel('Document Name')
                            ->valueLabel('Reference / URL')
                            ->keyPlaceholder('e.g., Inspection Photo')
                            ->valuePlaceholder('e.g., https://storage.example.com/photo.jpg')
                            ->addActionLabel('Add Reference')
                            ->reorderable()
                            ->helperText('Links to photos, reports, or external documents.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
//                Group::make([
//                    Section::make('Maintenance Overview')
//                        ->description('Core maintenance request and operational details.')
//                        ->icon('heroicon-o-wrench-screwdriver')
//                        ->schema([
//                            Select::make('asset_id')
//                                ->relationship('asset', 'name')
//                                ->label('Asset')
//                                ->required()
//                                ->searchable()
//                                ->preload(),
//                            Select::make('work_order_id')
//                                ->relationship('workOrder', 'work_order_number')
//                                ->label('Related Work Order')
//                                ->searchable()
//                                ->preload()
//                                ->placeholder('Optional'),
//
//                            Select::make('type')
//                                ->options(MaintenanceType::class)
//                                ->required(),
//                            Select::make('status')
//                                ->options(MaintenanceStatus::class)
//                                ->default(MaintenanceStatus::SCHEDULED)
//                                ->required(),
//                            RichEditor::make('description')
//                                ->required()
//                                ->toolbarButtons([
//                                    'bold',
//                                    'italic',
//                                    'underline',
//                                    'bulletList',
//                                    'orderedList',
//                                    'h2',
//                                    'h3',
//                                    'blockquote',
//                                ])
//                                ->columnSpanFull(),
//                        ])
//                        ->columns(2),
//
//                    Section::make('Scheduling & Timeline')
//                        ->description('Maintenance timing, execution, and downtime tracking.')
//                        ->icon('heroicon-o-calendar-days')
//                        ->schema([
//                            DateTimePicker::make('scheduled_at')
//                                ->label('Scheduled At')
//                                ->seconds(false),
//                            DateTimePicker::make('started_at')
//                                ->label('Started At')
//                                ->seconds(false),
//                            DateTimePicker::make('completed_at')
//                                ->label('Completed At')
//                                ->seconds(false),
//                            DatePicker::make('next_maintenance_date')
//                                ->label('Next Maintenance'),
//                            TextInput::make('downtime_minutes')
//                                ->numeric()
//                                ->default(0)
//                                ->minValue(0)
//                                ->suffix('min')
//                                ->label('Downtime'),
//                        ])
//                        ->columns(2),
//                ]),
//
//                Group::make([
//                    Section::make('Personnel & Vendor')
//                        ->description('Technician and external vendor involvement.')
//                        ->icon('heroicon-o-users')
//                        ->schema([
//                            Select::make('performed_by')
//                                ->label('Performed By')
//                                ->options(User::pluck('name', 'id'))
//                                ->searchable()
//                                ->preload(),
//
//                            Select::make('vendor_id')
//                                ->relationship('vendor', 'name')
//                                ->label('Vendor')
//                                ->searchable()
//                                ->preload(),
//                        ])
//                        ->columns(1),
//
//                    Section::make('Financial Summary')
//                        ->description('Maintenance costs and budget tracking.')
//                        ->icon('heroicon-o-currency-dollar')
//                        ->schema([
//                            TextInput::make('total_cost')
//                                ->numeric()
//                                ->prefix('$')
//                                ->default(0)
//                                ->minValue(0)
//                                ->inputMode('decimal'),
//                            KeyValue::make('costs')
//                                ->keyLabel('Cost Type')
//                                ->valueLabel('Amount')
//                                ->addActionLabel('Add Cost'),
//                        ]),
//                ]),
//
//                /*
//                |--------------------------------------------------------------------------
//                | Technical Findings
//                |--------------------------------------------------------------------------
//                */
//
//                Section::make('Technical Findings')
//                    ->description('Inspection results, diagnostics, and performed actions.')
//                    ->icon('heroicon-o-cpu-chip')
//                    ->schema([
//
//                        Grid::make(2)
//                            ->schema([
//
//                                Textarea::make('findings')
//                                    ->rows(6)
//                                    ->autosize()
//                                    ->placeholder('Document findings, identified issues, and observations...'),
//
//                                Textarea::make('actions_taken')
//                                    ->rows(6)
//                                    ->autosize()
//                                    ->placeholder('Describe maintenance steps and corrective actions...'),
//
//                            ]),
//
//                    ])
//                    ->columnSpanFull(),
//
//                /*
//                |--------------------------------------------------------------------------
//                | Replaced Parts
//                |--------------------------------------------------------------------------
//                */
//
//                Section::make('Replaced Parts')
//                    ->description('Hardware and components replaced during maintenance.')
//                    ->icon('heroicon-o-cog-6-tooth')
//                    ->collapsible()
//                    ->schema([
//
//                        Repeater::make('parts_replaced')
//                            ->hiddenLabel()
//                            ->collapsed()
//                            ->cloneable()
//                            ->addActionLabel('Add Replacement Part')
//                            ->schema([
//
//                                Grid::make(2)
//                                    ->schema([
//
//                                        TextInput::make('part_name')
//                                            ->required()
//                                            ->maxLength(255),
//
//                                        TextInput::make('part_number')
//                                            ->maxLength(100),
//
//                                        TextInput::make('quantity')
//                                            ->numeric()
//                                            ->default(1)
//                                            ->minValue(1),
//
//                                        TextInput::make('cost')
//                                            ->numeric()
//                                            ->prefix('$')
//                                            ->minValue(0),
//
//                                    ]),
//
//                            ])
//                            ->columnSpanFull(),
//
//                    ])
//                    ->columnSpanFull(),
//
//                /*
//                |--------------------------------------------------------------------------
//                | Checklist & Attachments
//                |--------------------------------------------------------------------------
//                */
//
//                Section::make('Checklist & Attachments')
//                    ->description('Verification checklist results and attached records.')
//                    ->icon('heroicon-o-clipboard-document-check')
//                    ->collapsible()
//                    ->schema([
//
//                        KeyValue::make('checklist_results')
//                            ->keyLabel('Checklist Item')
//                            ->valueLabel('Result'),
//
//                        KeyValue::make('attachments')
//                            ->keyLabel('Attachment')
//                            ->valueLabel('Reference / URL'),
//
//                    ])
//                    ->columns(2)
//                    ->columnSpanFull(),
            ]);
    }
}
