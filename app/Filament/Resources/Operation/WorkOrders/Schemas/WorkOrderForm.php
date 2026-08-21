<?php

namespace App\Filament\Resources\Operation\WorkOrders\Schemas;

use App\Enums\V1\WorkOrderPriority;
use App\Enums\V1\WorkOrderStatus;
use App\Enums\V1\WorkOrderTaskStatus;
use App\Enums\V1\WorkOrderType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class WorkOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    // ═════════════════════════════════════════════════════
                    // WORK ORDER INFORMATION
                    // ═════════════════════════════════════════════════════
                    Section::make('Work Order Information')
                        ->description('Core work order details and operational classification.')
                        ->icon('heroicon-o-wrench-screwdriver')
                        ->compact()
                        ->schema([
                            // ── Work Order Number ──
                            TextInput::make('work_order_number')
                                ->label('Work Order Number')
                                ->disabled()
                                ->dehydrated(false)
                                ->maxLength(50)
                                ->prefixIcon('heroicon-o-hashtag')
                                ->placeholder('Generated when saved')
                                ->helperText('Generated atomically when the work order is created.'),

                            // ── Title ──
                            TextInput::make('title')
                                ->label('Work Order Title')
                                ->required()
                                ->maxLength(255)
                                ->prefixIcon('heroicon-o-pencil')
                                ->placeholder('Replace faulty network switch in Building A')
                                ->autocomplete(false)
                                ->helperText('Clear, descriptive title for quick identification.'),

                            // ── Work Order Type ──
                            Select::make('type')
                                ->label('Work Order Type')
                                ->options(WorkOrderType::class)
                                ->enum(WorkOrderType::class)
                                ->disabled()
                                ->dehydrated(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-tag')
                                ->placeholder('Select type...')
                                ->helperText('Categorizes the nature of the work.'),

                            // ── Status ──
                            Select::make('status')
                                ->label('Current Status')
                                ->options(WorkOrderStatus::class)
                                ->enum(WorkOrderStatus::class)
                                ->default(WorkOrderStatus::DRAFT)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-signal')
                                ->helperText('Use workflow actions to submit, approve, start, complete, close, or cancel work.'),

                            // ── Priority ──
                            Select::make('priority')
                                ->label('Priority Level')
                                ->options(WorkOrderPriority::class)
                                ->enum(WorkOrderPriority::class)
                                ->default(WorkOrderPriority::P3)
                                ->native(false)
                                ->prefixIcon('heroicon-o-exclamation-triangle')
                                ->helperText('P1 = Critical (4h response), P2 = High (8h), P3 = Normal (24h), P4 = Low (72h)')
                                ->live()
                                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                    $dueAt = $get('due_at');
                                    if (blank($dueAt) && filled($state)) {
                                        $hours = match ($state->value ?? $state) {
                                            'P1', WorkOrderPriority::P1 => 4,
                                            'P2', WorkOrderPriority::P2 => 8,
                                            'P3', WorkOrderPriority::P3 => 24,
                                            'P4', WorkOrderPriority::P4 => 72,
                                            default => 24,
                                        };
                                        $set('due_at', now()->addHours($hours));
                                    }
                                }),

                            // ── Description ──
                            RichEditor::make('description')
                                ->label('Work Description')
                                ->placeholder('Describe the issue, task scope, or operational requirement in detail...')
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'underline',
                                    'bulletList',
                                    'orderedList',
                                    'redo',
                                    'undo',
                                    'link',
                                ])
                                ->columnSpanFull()
                                ->helperText('Include symptoms, steps to reproduce, and expected outcomes.'),
                        ]),

                    // ═════════════════════════════════════════════════════
                    // TASK CHECKLIST
                    // ═════════════════════════════════════════════════════
                    Section::make('Task Checklist')
                        ->description('Track work order execution tasks and assignments.')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->compact()
                        ->collapsible()
                        ->collapsed(fn ($operation) => $operation === 'edit' && $operation !== 'create')
                        ->schema([
                            Repeater::make('tasks')
                                ->relationship('tasks')
                                ->label('Tasks')
                                ->collapsible()
                                ->cloneable()
                                ->reorderable()
                                ->reorderableWithButtons()
                                ->itemLabel(
                                    fn (array $state): ?string => $state['title'] ?? 'New Task'
                                )
                                ->addActionLabel('Add Task')
                                ->schema([
                                    // ── Task Title ──
                                    TextInput::make('title')
                                        ->label('Task Title')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('Inspect power supply unit for damage')
                                        ->autocomplete(false),

                                    Grid::make(2)
                                        ->schema([
                                            // ── Task Status ──
                                            Select::make('status')
                                                ->label('Task Status')
                                                ->options(WorkOrderTaskStatus::class)
                                                ->enum(WorkOrderTaskStatus::class)
                                                ->default(WorkOrderTaskStatus::PENDING)
                                                ->native(false)
                                                ->prefixIcon('heroicon-o-signal')
                                                ->live()
                                                ->afterStateUpdated(function (Set $set, $state) {
                                                    if ($state === WorkOrderTaskStatus::IN_PROGRESS && blank($set('started_at'))) {
                                                        $set('started_at', now());
                                                    } elseif ($state === WorkOrderTaskStatus::COMPLETED) {
                                                        $set('completed_at', now());
                                                    }
                                                }),

                                            // ── Assigned Technician ──
                                            Select::make('assigned_to')
                                                ->label('Assigned Technician')
                                                ->relationship(
                                                    name: 'assignedToUser',
                                                    titleAttribute: 'name',
                                                    modifyQueryUsing: fn ($query) => $query->orderBy('name')
                                                )
                                                ->searchable()
                                                ->preload()
                                                ->native(false)
                                                ->prefixIcon('heroicon-o-user')
                                                ->placeholder('Unassigned'),
                                        ]),

                                    Grid::make(3)
                                        ->schema([
                                            // ── Started At ──
                                            DateTimePicker::make('started_at')
                                                ->label('Started At')
                                                ->native(false)
                                                ->prefixIcon('heroicon-o-play')
                                                ->maxDate(now())
                                                ->helperText('When work on this task began.'),

                                            // ── Completed At ──
                                            DateTimePicker::make('completed_at')
                                                ->label('Completed At')
                                                ->native(false)
                                                ->prefixIcon('heroicon-o-check-circle')
                                                ->minDate(fn (Get $get) => $get('started_at'))
                                                ->helperText('Must be after started at.'),

                                            // ── Estimated Time ──
                                            TextInput::make('estimated_minutes')
                                                ->label('Estimated Time')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(1)
                                                ->maxValue(10080) // 1 week in minutes
                                                ->suffix('min')
                                                ->prefixIcon('heroicon-o-clock')
                                                ->placeholder('60')
                                                ->helperText('Estimated duration in minutes.'),
                                        ]),
                                ])
                                ->hiddenLabel()
                                ->columnSpanFull()
                                ->helperText('Break down the work order into actionable, trackable tasks.'),
                        ]),
                ])->columnSpan(8),

                Group::make([
                    // ═════════════════════════════════════════════════════
                    // ASSIGNMENT & SCHEDULING
                    // ═════════════════════════════════════════════════════
                    Section::make('Assignment & Scheduling')
                        ->description('Assign work order ownership and operational schedule.')
                        ->icon('heroicon-o-user-group')
                        ->compact()
                        ->schema([
                            // ── Related Asset ──
                            Select::make('asset_id')
                                ->label('Related Asset')
                                ->relationship(
                                    name: 'asset',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-server')
                                ->placeholder('No specific asset...')
                                ->helperText('Asset requiring maintenance or inspection.'),

                            // ── Location ──
                            Select::make('location_id')
                                ->label('Work Location')
                                ->relationship(
                                    name: 'location',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-map-pin')
                                ->placeholder('Select location...')
                                ->helperText('Where the work will be performed.'),

                            // ── Assigned Technician ──
                            Select::make('assigned_to')
                                ->label('Assigned Technician')
                                ->relationship(
                                    name: 'assignedToUser',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn ($query) => $query->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-user-circle')
                                ->placeholder('Unassigned...')
                                ->helperText('Primary technician responsible for this work order.'),

                            // ── Requested By ──
                            Select::make('requested_by')
                                ->label('Requested By')
                                ->relationship(
                                    name: 'requestedByUser',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn ($query) => $query->orderBy('name')
                                )
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->prefixIcon('heroicon-o-user')
                                ->placeholder('System generated...')
                                ->default(fn () => Auth::id())
                                ->helperText('Person who initiated this work order.'),

                            // ── Due Date ──
                            DateTimePicker::make('due_at')
                                ->label('Due Date')
                                ->native(false)
                                ->prefixIcon('heroicon-o-calendar')
                                ->minDate(now())
                                ->helperText('Deadline for work order completion. Auto-set by priority.'),
                        ]),

                    // ═════════════════════════════════════════════════════
                    // SLA TARGETS
                    // ═════════════════════════════════════════════════════
                    Section::make('SLA Targets')
                        ->description('Automatically calculated service-level deadlines.')
                        ->icon('heroicon-o-clock')
                        ->compact()
                        ->schema([
                            // ── Respond By ──
                            DateTimePicker::make('sla_response_by')
                                ->label('Respond By')
                                ->disabled()
                                ->dehydrated(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-chat-bubble-left-right')
                                ->helperText('Calculated from priority: P1=4h, P2=8h, P3=24h, P4=72h.'),

                            // ── Resolve By ──
                            DateTimePicker::make('sla_resolve_by')
                                ->label('Resolve By')
                                ->disabled()
                                ->dehydrated(false)
                                ->native(false)
                                ->prefixIcon('heroicon-o-check-badge')
                                ->helperText('Calculated from priority and work order type.'),
                        ]),

                    // ═════════════════════════════════════════════════════
                    // COST TRACKING
                    // ═════════════════════════════════════════════════════
                    Section::make('Cost Tracking')
                        ->description('Estimated and actual operational costs.')
                        ->icon('heroicon-o-banknotes')
                        ->compact()
                        ->schema([
                            // ── Estimated Cost ──
                            TextInput::make('estimated_cost')
                                ->label('Estimated Cost')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->prefix(config('ims.finance.currency', '$'))
                                ->prefixIcon('heroicon-o-calculator')
                                ->placeholder('0.00')
                                ->live(onBlur: true)
                                ->helperText('Pre-work cost estimate.'),

                            // ── Actual Cost ──
                            TextInput::make('actual_cost')
                                ->label('Actual Cost')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->prefix(config('ims.finance.currency', '$'))
                                ->prefixIcon('heroicon-o-currency-dollar')
                                ->placeholder('0.00')
                                ->helperText('Final cost after work completion.'),
                        ]),
                ])->columnSpan(4),
                //                Group::make([
                //                    Section::make('Work Order Information')
                //                        ->description('Core work order details and operational classification.')
                //                        ->icon('heroicon-o-wrench-screwdriver')
                //                        ->schema([
                //                            TextInput::make('work_order_number')
                //                                ->label('Work Order Number')
                //                                ->required()
                //                                ->unique(ignoreRecord: true)
                //                                ->maxLength(50)
                //                                ->placeholder('WO-2026-0001'),
                //                            TextInput::make('title')
                //                                ->label('Title')
                //                                ->required()
                //                                ->maxLength(255)
                //                                ->placeholder('Replace faulty network switch'),
                //                            Select::make('type')
                //                                ->label('Work Order Type')
                //                                ->options(WorkOrderType::class)
                //                                ->required()
                //                                ->native(false)
                //                                ->searchable(),
                //                            Select::make('status')
                //                                ->label('Status')
                //                                ->options(WorkOrderStatus::class)
                //                                ->default(WorkOrderStatus::DRAFT)
                //                                ->required()
                //                                ->native(false),
                //                            Select::make('priority')
                //                                ->label('Priority')
                //                                ->options(WorkOrderPriority::class)
                //                                ->enum(WorkOrderPriority::class)
                //                                ->default(WorkOrderPriority::P3)
                //                                ->native(false)
                //                                ->helperText('Priority level for operational handling'),
                //                            RichEditor::make('description')
                //                                ->label('Work Description')
                //                                ->placeholder('Describe the issue, task scope, or operational requirement...')
                //                                ->toolbarButtons([
                //                                    'bold',
                //                                    'italic',
                //                                    'bulletList',
                //                                    'orderedList',
                //                                    'redo',
                //                                    'undo',
                //                                ])
                //                                ->columnSpanFull(),
                //                        ]),
                //
                //                    Section::make('Task Checklist')
                //                        ->description('Track work order execution tasks and assignments.')
                //                        ->icon('heroicon-o-clipboard-document-check')
                //                        ->schema([
                //                            Repeater::make('tasks')
                //                                ->relationship('tasks')
                //                                ->collapsible()
                //                                ->cloneable()
                //                                ->reorderable()
                //                                ->itemLabel(
                //                                    fn(array $state): ?string =>
                //                                    $state['title'] ?? 'Task Item'
                //                                )
                //                                ->schema([
                //                                    TextInput::make('title')
                //                                        ->label('Task Title')
                //                                        ->required()
                //                                        ->placeholder('Inspect power supply'),
                //                                    Grid::make(2)
                //                                        ->schema([
                //                                            Select::make('status')
                //                                                ->options(WorkOrderTaskStatus::class)
                //                                                ->label('Task Status')
                //                                                // ->options([
                //                                                //     'pending' => 'Pending',
                //                                                //     'in_progress' => 'In Progress',
                //                                                //     'completed' => 'Completed',
                //                                                //     'skipped' => 'Skipped',
                //                                                //     'failed' => 'Failed',
                //                                                // ])
                //                                                ->default('pending')
                //                                                ->native(false),
                //                                            Select::make('assigned_to')
                //                                                ->relationship('assignedToUser', 'name')
                //                                                ->label('Assigned Technician')
                //                                                ->searchable()
                //                                                ->preload()
                //                                                ->native(false),
                //                                        ]),
                //                                    Grid::make(3)->schema([
                //                                        DateTimePicker::make('started_at')
                //                                            ->label('Started At')
                //                                            ->native(false),
                //                                        DateTimePicker::make('completed_at')
                //                                            ->label('Completed At')
                //                                            ->native(false),
                //                                        TextInput::make('estimated_minutes')
                //                                            ->label('Estimated Time')
                //                                            ->numeric()
                //                                            ->suffix('Minutes'),
                //                                    ]),
                //                                ])
                //                                ->hiddenLabel()
                //                                ->columnSpanFull(),
                //                        ]),
                //                ])->columnSpan(8),
                //                Group::make([
                //                    Section::make('Assignment & Scheduling')
                //                        ->description('Assign work order ownership and operational schedule.')
                //                        ->icon('heroicon-o-user-group')
                //                        ->schema([
                //                            Select::make('asset_id')
                //                                ->relationship('asset', 'name')
                //                                ->label('Related Asset')
                //                                ->searchable(),
                //                            Select::make('location_id')
                //                                ->relationship('location', 'name')
                //                                ->label('Location')
                //                                ->searchable(),
                //                            Select::make('assigned_to')
                //                                ->relationship('assignedToUser', 'name')
                //                                ->label('Assigned Technician')
                //                                ->searchable(),
                //                            Select::make('requested_by')
                //                                ->relationship('requestedByUser', 'name')
                //                                ->label('Requested By')
                //                                ->searchable(),
                //                            DateTimePicker::make('due_at')
                //                                ->label('Due Date')
                //                                ->native(false),
                //                        ]),
                //
                //                    Section::make('SLA Targets')
                //                        ->description('Automatically calculated service-level deadlines.')
                //                        ->icon('heroicon-o-clock')
                //                        ->schema([
                //                            DateTimePicker::make('sla_response_by')
                //                                ->label('Respond By')
                //                                ->disabled()
                //                                ->dehydrated(false)
                //                                ->native(false),
                //                            DateTimePicker::make('sla_resolve_by')
                //                                ->label('Resolve By')
                //                                ->disabled()
                //                                ->dehydrated(false)
                //                                ->native(false),
                //                        ]),
                //
                //                    Section::make('Cost Tracking')
                //                        ->description('Estimated and actual operational costs.')
                //                        ->icon('heroicon-o-banknotes')
                //                        ->schema([
                //                            TextInput::make('estimated_cost')
                //                                ->label('Estimated Cost')
                //                                ->numeric()
                //                                ->prefix(config('ims.finance.currency'))
                //                                ->placeholder('0.00'),
                //                            TextInput::make('actual_cost')
                //                                ->label('Actual Cost')
                //                                ->numeric()
                //                                ->prefix(config('ims.finance.currency'))
                //                                ->placeholder('0.00'),
                //                        ]),
                //                ])->columnSpan(4),
            ])->columns(12);
    }
}
