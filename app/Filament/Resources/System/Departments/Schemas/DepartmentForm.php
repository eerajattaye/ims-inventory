<?php

namespace App\Filament\Resources\System\Departments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Department Information')
                    ->description('Core details and organizational hierarchy for the department.')
                    ->icon('heroicon-o-building-library')
                    ->compact()
                    ->schema([
                        // ── Department Name ──
                        TextInput::make('name')
                            ->label('Department Name')
                            ->required()
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-building-office')
                            ->placeholder('Information Technology')
                            ->autocomplete(false)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                if (blank($get('code')) && filled($state)) {
                                    $initials = collect(explode(' ', $state))
                                        ->map(fn($word) => Str::upper(Str::substr($word, 0, 1)))
                                        ->implode('');
                                    $set('code', Str::limit($initials . '-' . str_pad(\App\Models\V1\Department::max('id') + 1, 3, '0', STR_PAD_LEFT), 30, ''));
                                }
                            })
                            ->helperText('Full official name of the department.'),

                        // ── Department Code ──
                        TextInput::make('code')
                            ->label('Department Code')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30)
                            ->prefixIcon('heroicon-o-hashtag')
                            ->placeholder('IT-001')
                            ->autocomplete(false)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                if (blank($get('name')) && filled($state)) {
                                    $clean = Str::headline(str_replace(['-', '_', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], ' ', $state));
                                    $set('name', $clean);
                                }
                            })
                            ->helperText('Unique short code. Auto-generates from name.')
                            ->hint(fn($state): string => is_string($state) ? strlen($state) . '/30' : '0/30'),

                        // ── Parent Department ──
                        Select::make('parent_department_id')
                            ->label('Parent Department')
                            ->relationship(
                                name: 'parentDepartment',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn($query, Get $get) => $query
                                    ->where('is_active', true)
                                    ->when($get('id'), fn($q, $id) => $q->where('id', '!=', $id))
                                    ->orderBy('name')
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-arrow-up-circle')
                            ->placeholder('Top-level department (no parent)')
                            ->helperText('Leave empty for a top-level department.'),

                        // ── Active Toggle ──
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false)
                            ->onIcon('heroicon-o-check-circle')
                            ->offIcon('heroicon-o-x-circle')
                            ->onColor('success')
                            ->offColor('danger')
                            ->helperText('Inactive departments are hidden from assignments and user management.')
                            ->hint(fn(Get $get): string => $get('is_active') ? 'Visible in operations' : 'Hidden from operations'),
                    ]),

                Section::make('Financial & Management')
                    ->description('Department leadership and financial allocation settings.')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        // ── Department Head ──
                        Select::make('head_user_id')
                            ->label('Department Head')
                            ->relationship(
                                name: 'headUser',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn($query) => $query->orderBy('name')
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-user-circle')
                            ->placeholder('Select department head...')
                            ->helperText('Person responsible for budget, staffing, and operations.'),
                    ])
            ]);
    }
}
