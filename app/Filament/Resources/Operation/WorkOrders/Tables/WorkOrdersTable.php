<?php

namespace App\Filament\Resources\Operation\WorkOrders\Tables;

use App\Enums\V1\WorkOrderPriority;
use App\Enums\V1\WorkOrderStatus;
use App\Enums\V1\WorkOrderType;
use App\Models\V1\WorkOrder;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class WorkOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('work_order_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')->limit(50),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('priority')->badge(),
                TextColumn::make('asset.name'),
                TextColumn::make('assignedToUser.name')->label('Assigned To'),
                TextColumn::make('due_at')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_sla_met')
                    ->label('SLA Met')
                    ->boolean()
                    ->getStateUsing(fn(WorkOrder $record): bool => $record->isSlaMet()),
            ])
            ->filters([
                SelectFilter::make('status')->options(WorkOrderStatus::class),
                SelectFilter::make('type')->options(WorkOrderType::class),
                SelectFilter::make('priority')->options(WorkOrderPriority::class),
                SelectFilter::make('asset_id')->relationship('asset', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('submit')
                    ->label('Submit')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->action(fn (WorkOrder $record) => $record->submit())
                    ->visible(fn (WorkOrder $record): bool => $record->status === WorkOrderStatus::DRAFT),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-badge')
                    ->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn (WorkOrder $record) => $record->approve(auth()->user()))
                    ->visible(fn (WorkOrder $record): bool => $record->status === WorkOrderStatus::SUBMITTED),
                Action::make('start')
                    ->label('Start Work')
                    ->icon('heroicon-o-play')
                    ->requiresConfirmation()
                    ->action(function (WorkOrder $record): void {
                        $record->start();
                        Notification::make()->success()->title('Work order started')->send();
                    })
                    ->visible(fn (WorkOrder $record): bool => $record->status === WorkOrderStatus::APPROVED),
                Action::make('complete')
                    ->label('Complete')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->action(function (WorkOrder $record): void {
                        $record->complete(auth()->user());
                        Notification::make()->success()->title('Work order completed')->send();
                    })
                    ->visible(fn (WorkOrder $record): bool => $record->status === WorkOrderStatus::IN_PROGRESS),
                Action::make('close')
                    ->label('Close')
                    ->requiresConfirmation()
                    ->schema([Textarea::make('closure_notes')])
                    ->action(fn (WorkOrder $record, array $data) => $record->close($data['closure_notes'] ?? null))
                    ->visible(fn (WorkOrder $record): bool => $record->status === WorkOrderStatus::COMPLETED),
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->schema([Textarea::make('reason')->required()])
                    ->action(fn (WorkOrder $record, array $data) => $record->cancel($data['reason']))
                    ->visible(fn (WorkOrder $record): bool => ! in_array($record->status, [WorkOrderStatus::COMPLETED, WorkOrderStatus::CLOSED, WorkOrderStatus::CANCELLED], true)),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
