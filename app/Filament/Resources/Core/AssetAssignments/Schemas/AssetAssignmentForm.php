<?php

namespace App\Filament\Resources\Core\AssetAssignments\Schemas;

use App\Enums\V1\AssignmentType;
use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\AssetAssignment;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class AssetAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([
                        Section::make('Assignment Details')
                            ->description('Core assignment relationship and ownership information.')
                            ->icon('heroicon-o-user-plus')
                            ->compact()
                            ->columns(2)
                            ->schema([
                                Select::make('asset_id')
                                    ->label('Asset')
                                    ->relationship(
                                        name: 'asset',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query
                                            // Currently it's commented because we want to show all assets, even those with active assignments.
                                            // ->where('is_active', true)
                                            // ->whereDoesntHave('assignments', fn($q) => $q->where('is_active', true))
                                            ->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-server')
                                    ->placeholder('Select an available asset...')
                                    ->helperText('Only assets without an active assignment are shown.')
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if (! $state) {
                                            return;
                                        }
                                        // Auto-populate assignment conditions from asset type defaults
                                        $asset = Asset::find($state);
                                        if ($asset?->template?->default_attributes) {
                                            $set('assignment_conditions', $asset->template->default_attributes);
                                        }
                                    }),

                                Select::make('assignment_type')
                                    ->label('Assignment Type')
                                    ->options(AssignmentType::class)
                                    ->enum(AssignmentType::class)
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-arrow-path-rounded-square')
                                    ->placeholder('Select type...')
                                    ->helperText('Determines who or what the asset is assigned to.')
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state): void {
                                        $set('assignable_id', null);
                                        $set('assignable_type', $state?->value);
                                    }),

                                Select::make('assignable_id')
                                    ->label('Assign To')
                                    ->options(function (Get $get) {
                                        $type = $get('assignment_type');
                                        if (! $type) {
                                            return [];
                                        }

                                        return match ($type->value) {
                                            User::class => User::query()
                                                ->orderBy('name')
                                                ->pluck('name', 'id'),
                                            Department::class => Department::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->pluck('name', 'id'),
                                            Location::class => Location::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->pluck('name', 'id'),
                                            WorkOrder::class => WorkOrder::query()
                                                ->whereIn('status', ['approved', 'in_progress', 'on_hold'])
                                                ->orderBy('work_order_number')
                                                ->pluck('work_order_number', 'id'),
                                            default => [],
                                        };
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->required()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-user-group')
                                    ->placeholder(fn (Get $get): string => $get('assignment_type') ? 'Select recipient...' : 'Choose assignment type first...')
                                    ->disabled(fn (Get $get): bool => blank($get('assignment_type')))
                                    ->helperText(fn (Get $get): string => blank($get('assignment_type'))
                                        ? 'Select an assignment type first.'
                                        : 'Only active/active records are shown.'
                                    )
                                    ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                                        $assetId = $get('asset_id');
                                        $type = $get('assignment_type');

                                        if (! $assetId || ! $state || ! $type) {
                                            return;
                                        }

                                        $exists = AssetAssignment::query()
                                            ->where('asset_id', $assetId)
                                            ->where('assignable_id', $state)
                                            ->where('assignable_type', $type->value)
                                            ->where('is_active', true)
                                            ->exists();

                                        if ($exists) {
                                            $set('assignable_id', null);
                                            Notification::make()
                                                ->title('Duplicate Assignment')
                                                ->body('This asset is already actively assigned to the selected entity.')
                                                ->danger()
                                                ->persistent()
                                                ->send();
                                        }
                                    }),

                                Hidden::make('assignable_type')
                                    ->dehydrated()
                                    ->required(),
                            ]),

                        Section::make('Conditions & Notes')
                            ->description('Document assignment conditions, responsibilities, and notes.')
                            ->icon('heroicon-o-document-text')
                            ->compact()
                            ->schema([
                                KeyValue::make('assignment_conditions')
                                    ->label('Assignment Conditions')
                                    ->keyLabel('Condition')
                                    ->valueLabel('Details')
                                    ->keyPlaceholder('e.g., Return Policy')
                                    ->valuePlaceholder('e.g., Must return within 30 days')
                                    ->addActionLabel('Add Condition')
                                    ->columnSpanFull()
                                    ->reorderable()
                                    ->helperText('Terms, responsibilities, and conditions of this assignment.'),

                                Textarea::make('notes')
                                    ->label('Additional Notes')
                                    ->rows(5)
                                    ->maxLength(5000)
                                    ->columnSpanFull()
                                    ->placeholder("• Ensure assets are assigned to the correct entity.\n".
                                        "• Avoid duplicate active assignments.\n".
                                        "• Record return conditions and transfer notes.\n".
                                        '• Verify asset status before assignment.')
                                    ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/5000')
                                    ->helperText('Free-form notes about this assignment.'),
                            ]),
                    ])
                    ->columnSpan(8),

                Grid::make(1)
                    ->schema([
                        Section::make('Assignment Timeline')
                            ->description('Track assignment lifecycle and return dates.')
                            ->icon('heroicon-o-calendar-days')
                            ->compact()
                            ->schema([
                                DateTimePicker::make('assigned_at')
                                    ->label('Assigned At')
                                    ->required()
                                    ->seconds(false)
                                    ->default(now())
                                    ->prefixIcon('heroicon-o-clock')
                                    ->maxDate(now()->addMinutes(5))
                                    ->helperText('Defaults to current time. Cannot be set in the future.')
                                    ->native(false),

                                DateTimePicker::make('expected_return_at')
                                    ->label('Expected Return Date')
                                    ->seconds(false)
                                    ->prefixIcon('heroicon-o-arrow-uturn-left')
                                    ->minDate(fn (Get $get) => $get('assigned_at'))
                                    ->native(false)
                                    ->helperText('Optional. When the asset is expected to be returned.'),
                            ]),

                        Section::make('Assignment Control')
                            ->description('Administrative assignment controls.')
                            ->icon('heroicon-o-shield-check')
                            ->compact()
                            ->schema([
                                Select::make('assigned_by')
                                    ->label('Assigned By')
                                    ->relationship(
                                        name: 'assignedByUser',
                                        titleAttribute: 'name',
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-user')
                                    ->default(fn () => Auth::id())
                                    ->helperText('User creating this assignment. Defaults to you.'),

                                Toggle::make('is_active')
                                    ->label('Active Assignment')
                                    ->default(true)
                                    ->inline(false)
                                    ->onIcon('heroicon-o-check-circle')
                                    ->offIcon('heroicon-o-x-circle')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->helperText('Inactive assignments are considered returned or closed.')
                                    ->hint(fn (Get $get): string => $get('is_active') ? 'Currently active' : 'Returned/Closed'),
                            ]),
                    ])
                    ->columnSpan(4),
                //                Grid::make(1)
                //                    ->schema([
                //                        Section::make('Assignment Details')
                //                            ->description('Core assignment relationship and ownership information.')
                //                            ->icon(Icons::USERPLUS)
                //                            ->columns(2)
                //                            ->schema([
                //                                Select::make('asset_id')
                //                                    ->label('Asset')
                //                                    ->relationship('asset', 'name')
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->native(false),
                //
                //                                Select::make('assignment_type')
                //                                    ->label('Assignment Type')
                //                                    ->options(AssignmentType::class)
                //                                    ->required()
                //                                    ->reactive()
                //                                    ->native(false)
                //                                    ->afterStateUpdated(function (Set $set, $state): void {
                //                                        $set('assignable_id', null);
                //                                        $set('assignable_type', $state?->value);
                //                                    }),
                //
                //                                Select::make('assignable_id')
                //                                    ->label('Assign To')
                //                                    ->options(function (Get $get) {
                //                                        $type = $get('assignment_type');
                //                                        if (!$type) {
                //                                            return [];
                //                                        }
                //
                //                                        return match ($type->value) {
                //                                            User::class => User::query()
                //                                                ->orderBy('name')
                //                                                ->pluck('name', 'id'),
                //                                            Department::class => Department::query()
                //                                                ->orderBy('name')
                //                                                ->pluck('name', 'id'),
                //                                            Location::class => Location::query()
                //                                                ->orderBy('name')
                //                                                ->pluck('name', 'id'),
                //                                            WorkOrder::class => WorkOrder::query()
                //                                                ->orderBy('work_order_number')
                //                                                ->pluck('work_order_number', 'id'),
                //                                            default => [],
                //                                        };
                //                                    })
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->live(onBlur: true)
                //                                    ->required()
                //                                    ->native(false)
                //                                    ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                //                                        $assetId = $get('asset_id');
                //                                        $type = $get('assignment_type');
                //
                //                                        if (!$assetId || !$state || !$type) {
                //                                            return;
                //                                        }
                //
                //                                        $exists = \App\Models\V1\AssetAssignment::query()
                //                                            ->where('asset_id', $assetId)
                //                                            ->where('assignable_id', $state)
                //                                            ->where('assignable_type', $type->value)
                //                                            ->where('is_active', true)
                //                                            ->exists();
                //                                        if ($exists) {
                //                                            $set('assignable_id', null);
                //                                            Notification::make()
                //                                                ->title('Duplicate Assignment')
                //                                                ->body('This asset is already actively assigned to the selected entity.')
                //                                                ->danger()
                //                                                ->persistent()
                //                                                ->send();
                //                                        }
                //                                    }),
                //                                Hidden::make('assignable_type'),
                //                            ]),
                //                        Section::make('Conditions & Notes')
                //                            ->description('Document assignment conditions, responsibilities, and notes.')
                //                            ->icon(Icons::DOCUMENT)
                //                            ->schema([
                //                                KeyValue::make('assignment_conditions')
                //                                    ->label('Assignment Conditions')
                //                                    ->keyLabel('Condition')
                //                                    ->valueLabel('Details')
                //                                    ->addActionLabel('Add Condition')
                //                                    ->columnSpanFull(),
                //                                Textarea::make('notes')
                //                                    ->label('Additional Notes')
                //                                    ->rows(5)
                //                                    ->columnSpanFull()
                //                                    ->placeholder("• Ensure assets are assigned to the correct entity.\n" .
                //                                        "• Avoid duplicate active assignments.\n" .
                //                                        "• Record return conditions and transfer notes.\n" .
                //                                        "• Verify asset status before assignment."),
                //                            ]),
                //                    ])
                //                    ->columnSpan(8),
                //
                //                Grid::make(1)
                //                    ->schema([
                //                        Section::make('Assignment Timeline')
                //                            ->description('Track assignment lifecycle and return dates.')
                //                            ->icon(Icons::CALENDAR)
                //                            ->schema([
                //                                DateTimePicker::make('assigned_at')
                //                                    ->label('Assigned At')
                //                                    ->required()
                //                                    ->seconds(false)
                //                                    ->default(now())
                //                            ]),
                //                        Section::make('Assignment Control')
                //                            ->description('Administrative assignment controls.')
                //                            ->icon(Icons::SHIELDCHECK)
                //                            ->schema([
                //                                Select::make('assigned_by')
                //                                    ->label('Assigned By')
                //                                    ->relationship('assignedByUser', 'name')
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->native(false),
                //                                Toggle::make('is_active')
                //                                    ->label('Active Assignment')
                //                                    ->default(true)
                //                                    ->inline(false),
                //                            ]),
                //                    ])
                //                    ->columnSpan(4),
            ])->columns(12);
    }
}
