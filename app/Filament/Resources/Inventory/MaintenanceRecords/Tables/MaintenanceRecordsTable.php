<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Tables;

use App\Enums\Icons;
use App\Enums\V1\MaintenanceStatus;
use App\Enums\V1\MaintenanceType;
use App\Models\V1\MaintenanceRecord;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class MaintenanceRecordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset.name')
                    ->label('Asset')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('scheduled_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('completed_at')->dateTime(),
                TextColumn::make('downtime_minutes'),
                TextColumn::make('total_cost')->money(config('ims.finance.currency')),
                TextColumn::make('workOrder.work_order_number')
                    ->label('Work Order'),
                TextColumn::make('performedByUser.name')
                    ->label('Performed By'),

            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(MaintenanceType::class),
                SelectFilter::make('status')
                    ->options(MaintenanceStatus::class),
                SelectFilter::make('asset_id')
                    ->relationship('asset', 'name'),
                Filter::make('scheduled_at')
                    ->schema([
                        DatePicker::make('from'),
                        DatePicker::make('to'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('scheduled_at', '>=', $date))
                            ->when($data['to'], fn($q, $date) => $q->whereDate('scheduled_at', '<=', $date));
                    }),
                TernaryFilter::make('needs_follow_up')
                    ->label('Needs Follow-up')
                    ->queries(
                        true: fn($query) => $query->whereNotNull('next_maintenance_date')->where('next_maintenance_date', '<=', now()->addDays(30)),
                        false: fn($query) => $query->whereNull('next_maintenance_date'),
                    ),
            ])
            ->recordActions([

                Action::make('start')
                    ->label('Start')
                    ->icon('heroicon-o-play')
                    ->requiresConfirmation()
                    ->action(function (MaintenanceRecord $record): void {
                        $record->status = MaintenanceStatus::IN_PROGRESS;
                        $record->started_at = now();
                        $record->save();
                        Notification::make()->success()->title('Maintenance started')->send();
                    })
                    ->visible(fn(MaintenanceRecord $record) => $record->status === MaintenanceStatus::SCHEDULED),
                Action::make('complete')
                    ->label('Complete')
                    ->icon(Icons::CHECKS)
                    ->modalWidth('lg')
                    ->schema([
                        DateTimePicker::make('completed_at')->default(now()),
                        TextInput::make('downtime_minutes'),
                        Textarea::make('findings'),
                        Textarea::make('actions_taken'),
                        DatePicker::make('next_maintenance_date'),
                    ])
                    ->action(function (MaintenanceRecord $record, array $data): void {
                        $record->status = MaintenanceStatus::COMPLETED;
                        $record->completed_at = $data['completed_at'];
                        $record->downtime_minutes = $data['downtime_minutes'] ?? $record->downtime_minutes;
                        $record->findings = $data['findings'] ?? $record->findings;
                        $record->actions_taken = $data['actions_taken'] ?? $record->actions_taken;
                        $record->next_maintenance_date = $data['next_maintenance_date'] ?? $record->next_maintenance_date;
                        $record->save();

                        // Update asset's last and next maintenance dates
                        $asset = $record->asset;
                        $asset->last_maintenance_date = $record->completed_at->toDateString();
                        if ($record->next_maintenance_date) {
                            $asset->next_maintenance_date = $record->next_maintenance_date;
                        } else {
                            // Auto-calculate based on interval
                            $asset->updateNextMaintenanceDate();
                        }
                        $asset->save();

                        Notification::make()->success()->title('Maintenance completed')->send();
                    })
                    ->visible(fn(MaintenanceRecord $record) => $record->status === MaintenanceStatus::IN_PROGRESS),
                Action::make('defer')
                    ->label('Defer')
                    ->icon(Icons::CLOCK)
                    ->color('warning')
                    ->schema([
                        DatePicker::make('new_scheduled_date')->required(),
                        Textarea::make('deferral_reason')->required(),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->status = MaintenanceStatus::DEFERRED->value;
                        $record->scheduled_at = $data['new_scheduled_date'];
                        $record->metadata = array_merge($record->metadata ?? [], [
                            'deferral_reason' => $data['deferral_reason'],
                            'deferred_at' => now(),
                            'deferred_by' => auth()->id(),
                        ]);
                        $record->save();
                        Notification::make()->warning()->title('Maintenance deferred')->send();
                    })
                    ->visible(fn($record) => $record->status === MaintenanceStatus::SCHEDULED),
                Action::make('cancel')
                    ->label('Cancel')
                    ->icon(Icons::PROHIBIT)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->schema([Textarea::make('reason')->required()])
                    ->action(function ($record, array $data): void {
                        $record->status = MaintenanceStatus::CANCELLED->value;
                        $record->metadata = array_merge($record->metadata ?? [], [
                            'cancellation_reason' => $data['reason'],
                            'cancelled_at' => now(),
                            'cancelled_by' => auth()->id(),
                        ]);
                        $record->save();
                        Notification::make()->warning()->title('Maintenance cancelled')->send();
                    })
                    ->visible(fn($record) => in_array($record->status, [
                        MaintenanceStatus::SCHEDULED,
                        MaintenanceStatus::IN_PROGRESS
                    ])),
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn($record) => $record->status === MaintenanceStatus::SCHEDULED),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_complete')
                        ->label('Complete Selected')
                        ->action(fn($records) => $records->each(function ($record): void {
                            if ($record->status === MaintenanceStatus::IN_PROGRESS->value) {
                                $record->status = MaintenanceStatus::COMPLETED->value;
                                $record->completed_at = now();
                                $record->save();
                            }
                        }))
                ]),
            ]);
    }
}
