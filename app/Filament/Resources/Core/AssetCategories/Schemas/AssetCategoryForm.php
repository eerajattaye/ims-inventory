<?php

namespace App\Filament\Resources\Core\AssetCategories\Schemas;

use App\Enums\Icons;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AssetCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // CATEGORY INFORMATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Category Information')
                            ->description('Basic information about the asset category.')
                            ->icon('heroicon-o-tag')
                            ->compact()
                            ->schema([
                                // ── Parent Category ──
                                Select::make('parent_category_id')
                                    ->label('Parent Category')
                                    ->relationship(
                                        name: 'parentCategory',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query, Get $get) => $query
                                            ->where('is_active', true)
                                            ->when($get('id'), fn ($q, $id) => $q->where('id', '!=', $id)) // Prevent self-parenting
                                            ->orderBy('name')
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-folder')
                                    ->placeholder('Top-level category (no parent)')
                                    ->helperText('Leave empty for a top-level category.'),

                                // ── Category Code ──
                                TextInput::make('code')
                                    ->label('Category Code')
                                    ->required()
                                    ->maxLength(50)
                                    ->unique(ignoreRecord: true)
                                    ->prefixIcon('heroicon-o-hashtag')
                                    ->placeholder('LAPTOP')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (blank($get('name')) && filled($state)) {
                                            $set('name', Str::headline($state));
                                        }
                                    })
                                    ->helperText('Unique short code. Auto-generates name if left empty first.')
                                    ->hint(fn ($state): string => is_string($state) ? strlen($state).'/50' : '0/50'),

                                // ── Category Name ──
                                TextInput::make('name')
                                    ->label('Category Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->prefixIcon('heroicon-o-pencil')
                                    ->placeholder('Laptops & Notebooks')
                                    ->autocomplete(false)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if (blank($get('code')) && filled($state)) {
                                            $set('code', Str::upper(Str::slug($state, '_')));
                                        }
                                    })
                                    ->helperText('Display name for this category.'),

                                // ── Icon ──
                                TextInput::make('icon')
                                    ->label('Category Icon')
                                    ->maxLength(50)
                                    ->prefixIcon('heroicon-o-swatch')
                                    ->placeholder('heroicon-o-computer-desktop')
                                    ->datalist([
                                        'heroicon-o-computer-desktop',
                                        'heroicon-o-cpu-chip',
                                        'heroicon-o-server',
                                        'heroicon-o-printer',
                                        'heroicon-o-phone',
                                        'heroicon-o-video-camera',
                                        'heroicon-o-wifi',
                                        'heroicon-o-cog-6-tooth',
                                        'heroicon-o-truck',
                                        'heroicon-o-building-office',
                                        'heroicon-o-table-cells',
                                        'heroicon-o-bolt',
                                    ])
                                    ->helperText('Heroicon name for visual identification in menus and lists.'),

                                // ── Description ──
                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(4)
                                    ->maxLength(1000)
                                    ->columnSpanFull()
                                    ->placeholder('Describe the purpose and scope of this category...')
                                    ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/1000')
                                    ->helperText('Helps users understand what assets belong in this category.'),
                            ]),
                    ]),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // DEPRECIATION SETTINGS
                        // ═════════════════════════════════════════════════════
                        Section::make('Depreciation Settings')
                            ->description('Financial depreciation configuration.')
                            ->icon('heroicon-o-calculator')
                            ->compact()
                            ->schema([
                                // ── Depreciation Life ──
                                TextInput::make('depreciation_life_years')
                                    ->label('Depreciation Life')
                                    ->numeric()
                                    ->integer()
                                    ->default(5)
                                    ->minValue(1)
                                    ->maxValue(50)
                                    ->suffix('years')
                                    ->prefixIcon('heroicon-o-clock')
                                    ->placeholder('5')
                                    ->helperText('Number of years over which assets in this category depreciate.'),

                                // ── Depreciation Method ──
                                Select::make('depreciation_method')
                                    ->label('Depreciation Method')
                                    ->options([
                                        'straight_line' => 'Straight Line',
                                        'declining_balance' => 'Declining Balance',
                                        'sum_of_years_digits' => 'Sum of Years Digits',
                                        'units_of_production' => 'Units of Production',
                                    ])
                                    ->default('straight_line')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-chart-bar')
                                    ->helperText('Method used to calculate value reduction over time.'),
                            ])
                            ->columns(2),

                        // ═════════════════════════════════════════════════════
                        // BEHAVIOR & STATUS
                        // ═════════════════════════════════════════════════════
                        Section::make('Behavior & Status')
                            ->description('Control how this category behaves in the system.')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->compact()
                            ->schema([
                                // ── Tracking Type ──
                                ToggleButtons::make('tracking_type')
                                    ->label('Tracking Type')
                                    ->options([
                                        'serialized' => 'Serialized',
                                        'consumable' => 'Consumable',
                                    ])
                                    ->default('serialized')
                                    ->grouped()
                                    ->icons([
                                        'serialized' => 'heroicon-o-qr-code',
                                        'consumable' => 'heroicon-o-beaker',
                                    ])
                                    ->colors([
                                        'serialized' => 'primary',
                                        'consumable' => 'warning',
                                    ])
                                    ->helperText('Serialized: Track individual units by serial number. Consumable: Track by quantity only.'),

                                // ── Active Toggle ──
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->onIcon('heroicon-o-check-circle')
                                    ->offIcon('heroicon-o-x-circle')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->helperText('Inactive categories are hidden from asset creation and reporting.'),

                                // ── Sort Order ──
                                TextInput::make('sort_order')
                                    ->label('Sort Order')
                                    ->numeric()
                                    ->integer()
                                    ->default(0)
                                    ->minValue(0)
                                    ->maxValue(9999)
                                    ->prefixIcon('heroicon-o-bars-3')
                                    ->placeholder('0')
                                    ->helperText('Lower numbers appear first in dropdowns and lists.'),
                            ])
                            ->inlineLabel(),
                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Category Information')
                //                            ->description('Basic information about the asset category.')
                //                            ->icon(Icons::TAG)
                //                            ->schema([
                //                                Select::make('parent_category_id')
                //                                    ->label('Parent Category')
                //                                    ->relationship('parentCategory', 'name')
                //                                    ->searchable()
                //                                    ->preload()
                //                                    ->nullable(),
                //                                TextInput::make('code')
                //                                    ->label('Category Code')
                //                                    ->required()
                //                                    ->maxLength(50)
                //                                    ->unique(ignoreRecord: true),
                //                                TextInput::make('name')
                //                                    ->label('Category Name')
                //                                    ->required()
                //                                    ->maxLength(255)
                //                                    ->columnSpanFull(),
                //                                TextInput::make('icon')
                //                                    ->label('Icon')
                //                                    ->maxLength(50)
                //                                    ->placeholder('heroicon-o-computer-desktop'),
                //                                Textarea::make('description')
                //                                    ->label('Description')
                //                                    ->rows(4)
                //                                    ->columnSpanFull(),
                //                            ]),
                //                    ]),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Depreciation Settings')
                //                            ->description('Financial depreciation configuration.')
                //                            ->icon(Icons::CALCULATOR)
                //                            ->schema([
                //                                TextInput::make('depreciation_life_years')
                //                                    ->label('Depreciation Life (Years)')
                //                                    ->numeric()
                //                                    ->default(5)
                //                                    ->minValue(1)
                //                                    ->suffix('Years'),
                //
                //                                Select::make('depreciation_method')
                //                                    ->label('Depreciation Method')
                //                                    ->options([
                //                                        'straight_line' => 'Straight Line',
                //                                        'declining_balance' => 'Declining Balance',
                //                                        'sum_of_years_digits' => 'Sum of Years Digits',
                //                                    ])
                //                                    ->default('straight_line')
                //                                    ->native(false),
                //                            ])->columns(2),
                //
                //                        Section::make('Behavior & Status')
                //                            ->description('Control how this category behaves in the system.')
                //                            ->icon(Icons::SLIDER_HORIZONTAL)
                //                            ->schema([
                //                                ToggleButtons::make('tracking_type')
                //                                    ->label('Type')
                //                                    ->options([
                //                                        'serialized' => 'Serialized',
                //                                        'consumable' => 'Consumable',
                //                                    ])
                //                                    ->default('serialized')
                //                                    ->grouped(),
                //                                Toggle::make('is_active')
                //                                    ->label('Active')
                //                                    ->helperText('Inactive categories will be hidden.')
                //                                    ->default(true),
                //                                TextInput::make('sort_order')
                //                                    ->label('Sort Order')
                //                                    ->numeric()
                //                                    ->default(0)
                //                                    ->minValue(0),
                //                            ])->inlineLabel(),
                //                    ])
            ]);
    }

    public static function getForm()
    {
        return [
            Section::make('Basic Information')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50),
                    Textarea::make('description')
                        ->columnSpanFull(),
                    Select::make('parent_category_id')
                        ->relationship('parentCategory', 'name')
                        ->label('Parent Category')
                        ->searchable()
                        ->preload(),
                    TextInput::make('icon')
                        ->maxLength(50)
                        ->helperText('Heroicon name (e.g., "computer-desktop")'),
                    Toggle::make('is_active')
                        ->default(true),
                    TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                ])->columns(2),

            Section::make('Depreciation Defaults')
                ->schema([
                    TextInput::make('depreciation_life_years')
                        ->numeric()
                        ->default(5)
                        ->minValue(1),
                    Select::make('depreciation_method')
                        ->options([
                            'straight_line' => 'Straight Line',
                            'declining_balance' => 'Declining Balance',
                            'double_declining' => 'Double Declining',
                            'sum_of_years' => 'Sum of Years',
                        ])
                        ->default('straight_line'),
                ])->columns(2),

            Section::make('Tracking & Maintenance Flags')
                ->schema([
                    Toggle::make('is_trackable')
                        ->label('Track individual assets')
                        ->default(true),
                    Toggle::make('requires_maintenance')
                        ->label('Requires maintenance scheduling')
                        ->default(true),
                ])->columns(2),

            Section::make('Attribute Schemas')
                ->schema([
                    KeyValue::make('default_attributes')
                        ->label('Default Attributes')
                        ->keyLabel('Attribute')
                        ->valueLabel('Default Value'),
                    Repeater::make('required_fields')
                        ->label('Required Fields')
                        ->schema([
                            TextInput::make('field')
                                ->required(),
                            Select::make('type')
                                ->options([
                                    'text' => 'Text',
                                    'number' => 'Number',
                                    'date' => 'Date',
                                    'select' => 'Select',
                                ])
                                ->default('text'),
                        ])
                        ->collapsible(),
                ])->collapsible(),
        ];
    }
}
