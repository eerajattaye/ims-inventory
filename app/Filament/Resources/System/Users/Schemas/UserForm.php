<?php

namespace App\Filament\Resources\System\Users\Schemas;

use App\Enums\V1\UserType;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->description('Basic account and organizational details.')
                    ->icon('heroicon-o-user-circle')
                    ->compact()
                    ->schema([
                        // ── Full Name ──
                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-user')
                            ->placeholder('John Doe')
                            ->autocomplete(false)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                if (blank($get('email')) && filled($state)) {
                                    $slug = \Illuminate\Support\Str::slug($state, '.');
                                    $set('email', $slug . '@' . config('mail.from.domain', 'example.com'));
                                }
                            })
                            ->helperText('User\'s full legal name.'),

                        // ── Email Address ──
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-envelope')
                            ->placeholder('john.doe@example.com')
                            ->autocomplete(false)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, $state) {
                                if (filled($state)) {
                                    $set('email', \Illuminate\Support\Str::lower($state));
                                }
                            })
                            ->helperText('Primary email used for login and notifications. Must be unique.')
                            ->hint(fn($state): string => is_string($state) ? strlen($state) . '/255' : '0/255'),

                        // ── User Type ──
                        Select::make('type')
                            ->label('User Type')
                            ->options(UserType::class)
                            ->enum(UserType::class)
                            ->default(UserType::TECHNICIAN)
                            ->required()
                            ->native(false)
                            ->prefixIcon('heroicon-o-tag')
                            ->placeholder('Select type...')
                            ->helperText('Determines available features and permissions.'),

                        Toggle::make('is_active')
                            ->label('Active Account')
                            ->default(true)
                            ->helperText('Inactive users cannot sign in to the administration panel.'),

                        // ── Default Location ──
                        Select::make('default_location_id')
                            ->label('Default Location')
                            ->relationship(
                                name: 'defaultLocation',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn($query) => $query->where('is_active', true)->orderBy('name')
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-o-map-pin')
                            ->placeholder('Select default location...')
                            ->helperText('Primary work location for asset assignments and transfers.'),

                        // ── Timezone ──
                        TextInput::make('timezone')
                            ->label('Timezone')
                            ->default('UTC')
                            ->maxLength(50)
                            ->prefixIcon('heroicon-o-globe-alt')
                            ->placeholder('Asia/Kabul')
                            ->datalist([
                                'UTC',
                                'Asia/Kabul',
                                'Asia/Dubai',
                                'Asia/Karachi',
                                'Europe/London',
                                'America/New_York',
                                'America/Los_Angeles',
                                'Pacific/Auckland',
                            ])
                            ->helperText('IANA timezone identifier for localized timestamps.'),
                    ]),

                Section::make('Security & Authentication')
                    ->description('Password and authentication settings.')
                    ->icon('heroicon-o-shield-check')
                    ->compact()
                    ->hiddenOn('view')
                    ->schema([
                        // ── Password ──
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->rule(Password::default())
                            ->same('password_confirmation')
                            ->prefixIcon('heroicon-o-key')
                            ->placeholder('••••••••')
                            ->autocomplete(false)
                            ->helperText(fn(string $operation): string =>
                            $operation === 'edit'
                                ? 'Leave blank to keep current password. Minimum 8 characters.'
                                : 'Minimum 8 characters, including letters and numbers.'
                            ),

                        // ── Confirm Password ──
                        TextInput::make('password_confirmation')
                            ->label('Confirm Password')
                            ->password()
                            ->revealable()
                            ->dehydrated(false)
                            ->prefixIcon('heroicon-o-check-circle')
                            ->placeholder('••••••••')
                            ->autocomplete(false)
                            ->helperText('Re-enter password to confirm.'),
                    ]),

                Section::make('Preferences')
                    ->description('User-specific system and notification preferences.')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->compact()
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->schema([
                        KeyValue::make('preferences')
                            ->label('System Preferences')
                            ->keyLabel('Preference')
                            ->valueLabel('Value')
                            ->keyPlaceholder('e.g., theme')
                            ->valuePlaceholder('e.g., dark')
                            ->addActionLabel('Add Preference')
                            ->reorderable()
                            ->default([
                                'theme' => 'light',
                                'notifications' => 'enabled',
                                'language' => 'en',
                                'date_format' => 'Y-m-d',
                            ])
                            ->columnSpanFull()
                            ->helperText('UI theme, notification settings, language, and display preferences.'),
                    ]),
//                Section::make('User Information')
//                    ->description('Basic account and organizational details.')
//                    ->icon('heroicon-o-user-circle')
//                    ->schema([
//                        TextInput::make('name')
//                            ->label('Full Name')
//                            ->required()
//                            ->maxLength(255)
//                            ->placeholder('John Doe'),
//
//                        TextInput::make('email')
//                            ->label('Email Address')
//                            ->email()
//                            ->required()
//                            ->unique(ignoreRecord: true)
//                            ->maxLength(255)
//                            ->placeholder('john.doe@example.com')
//                            ->prefixIcon('heroicon-o-envelope'),
//
//                        Select::make('type')
//                            ->label('User Type')
//                            ->options(UserType::class)
//                            ->enum(UserType::class)
//                            ->default(UserType::TECHNICIAN)
//                            ->required()
//                            ->native(false)
//                            ->searchable(),
//
//                        Select::make('default_location_id')
//                            ->relationship('defaultLocation', 'name')
//                            ->label('Default Location')
//                            ->searchable()
//                            ->preload()
//                            ->native(false)
//                            ->placeholder('Select Default Location'),
//
//                        TextInput::make('timezone')
//                            ->label('Timezone')
//                            ->default('UTC')
//                            ->placeholder('Asia/Kabul')
//                            ->prefixIcon('heroicon-o-globe-alt'),
//
//                    ]),
//
//                Section::make('Security & Authentication')
//                    ->description('Password and authentication settings.')
//                    ->icon('heroicon-o-shield-check')
//                    ->hiddenOn('view')
//                    ->schema([
//                        TextInput::make('password')
//                            ->label('Password')
//                            ->password()
//                            ->revealable()
//                            ->dehydrated(fn($state) => filled($state))
//                            ->rule(Password::default())
//                            ->same('password_confirmation')
//                            ->helperText('Leave blank to keep current password'),
//
//                        TextInput::make('password_confirmation')
//                            ->label('Confirm Password')
//                            ->password()
//                            ->revealable()
//                            ->dehydrated(false),
//
//                    ]),
//
//                Section::make('Preferences')
//                    ->description('User-specific system and notification preferences.')
//                    ->icon('heroicon-o-adjustments-horizontal')
//                    ->collapsible()
//                    ->schema([
//                        KeyValue::make('preferences')
//                            ->keyLabel('Preference')
//                            ->valueLabel('Value')
//                            ->addActionLabel('Add Preference')
//                            ->default([
//                                'theme' => 'light',
//                                'notifications' => true,
//                            ])
//                            ->columnSpanFull(),
//
//                    ]),
            ]);
    }
}
