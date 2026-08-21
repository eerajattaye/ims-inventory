<?php

namespace App\Filament\Resources\System\Users\Tables;

use App\Enums\V1\UserType;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),
                //                TextColumn::make('email_verified_at')
//                    ->label('Email Verified')
//                    ->formatStateUsing(fn($state) => $state ? 'Verified' : 'Unverified')
//                    ->colors([
//                        'success' => fn($state): bool => $state !== null,
//                        'danger' => fn($state): bool => $state === null,
//                    ])
//                    ->badge(),
                TextColumn::make('type')
                    ->badge()
                    ->label('Role')
                    ->sortable()
                    ->searchable(),
                IconColumn::make('is_active')->boolean()->label('Active'),
                TextColumn::make('defaultLocation.name')
                    ->label('Default Location')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y')
                    ->sortable(),
                //                TextColumn::make('deleted_at')
//                    ->label('Deleted At')
//                    ->dateTime('M j, Y')
//                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(UserType::class),
                TernaryFilter::make('email_verified_at')
                    ->label('Email Verified')
                    ->queries(
                        true: fn($query) => $query->whereNotNull('email_verified_at'),
                        false: fn($query) => $query->whereNull('email_verified_at'),
                    ),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('reset_password')
                        ->label('Reset Password')
                        ->icon('heroicon-o-key')
                        ->authorize(fn(): bool => auth()->user()->isAdmin())
                        ->schema([
                            TextInput::make('password')
                                ->password()
                                ->required()
                                ->rule(Password::default())
                                ->same('password_confirmation'),
                            TextInput::make('password_confirmation')
                                ->password()
                                ->required(),
                        ])
                        ->action(function (User $record, array $data): void {
                            $record->password = Hash::make($data['password']);
                            $record->save();
                            Notification::make()
                                ->success()
                                ->title('Password reset')
                                ->body("Password for {$record->name} has been changed.")
                                ->send();
                        })->modalWidth('lg'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_verify')
                        ->label('Verify Emails')
                        ->authorize(fn(): bool => auth()->user()->isAdmin())
                        ->action(fn($records) => $records->each->update(['email_verified_at' => now()])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
