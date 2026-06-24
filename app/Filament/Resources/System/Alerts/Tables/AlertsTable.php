<?php

namespace App\Filament\Resources\System\Alerts\Tables;

use App\Enums\Icons;
use App\Enums\V1\AlertSeverity;
use App\Enums\V2\AlertStatus;
use App\Models\V1\Alert;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class AlertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('triggered_at')
                    ->label('Triggered')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('asset.name')
                    ->label('Asset')
                    ->searchable(),
                TextColumn::make('alert_type')->badge(),
                TextColumn::make('severity')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('expires_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_recurring')->boolean(),
            ])
            ->filters([
                SelectFilter::make('severity')
                    ->options(AlertSeverity::class),
                SelectFilter::make('status')
                    ->options(AlertStatus::class),
                SelectFilter::make('alert_type')
                    ->options(function () {
                        return Alert::distinct()->pluck('alert_type', 'alert_type')->toArray();
                    }),
                SelectFilter::make('asset_id')
                    ->relationship('asset', 'name'),
                Filter::make('triggered_at')
                    ->schema([
                        DatePicker::make('from_date'),
                        DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn($q, $date) => $q->whereDate('triggered_at', '>=', $date))
                            ->when($data['to_date'], fn($q, $date) => $q->whereDate('triggered_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('acknowledge')
                    ->label('Acknowledge')
                    ->icon(Icons::CHECKS)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (Alert $record): void {
                        $record->acknowledge(auth()->user());
                        Notification::make()
                            ->success()
                            ->title('Alert acknowledged')
                            ->send();
                    })
                    ->visible(fn(Alert $record) => $record->status === AlertStatus::ACTIVE->value),
                Action::make('resolve')
                    ->label('Resolve')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Alert $record): void {
                        $record->resolve(auth()->user());
                        Notification::make()
                            ->success()
                            ->title('Alert resolved')
                            ->send();
                    })
                    ->visible(fn(Alert $record) => in_array($record->status, [AlertStatus::ACTIVE->value, AlertStatus::ACKNOWLEDGED->value], true)),
                Action::make('dismiss')
                    ->label('Dismiss')
                    ->icon(Icons::PROHIBIT)
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(function ($record): void {
                        $record->dismiss();
                        Notification::make()
                            ->warning()
                            ->title('Alert dismissed')
                            ->send();
                    })
                    ->visible(fn(Alert $record) => $record->status !== AlertStatus::DISMISSED->value),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_acknowledge')
                        ->label('Acknowledge Selected')
                        ->action(fn($records) => $records->each->acknowledge(auth()->user())),
                    BulkAction::make('bulk_resolve')
                        ->label('Resolve Selected')
                        ->action(fn($records) => $records->each->resolve(auth()->user())),
                ]),
            ])->emptyStateIcon(Icons::BELLSLASH)
            ->emptyStateDescription('No alerts found');
    }
}
