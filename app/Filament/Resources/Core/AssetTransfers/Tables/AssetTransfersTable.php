<?php

namespace App\Filament\Resources\Core\AssetTransfers\Tables;

use App\Enums\V1\TransferStatus;
use App\Services\V1\AssetTransferService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class AssetTransfersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset.name')
                    ->label('Asset')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('fromLocation.name')->label('From'),
                TextColumn::make('toLocation.name')->label('To'),
                TextColumn::make('status')->badge(),
                TextColumn::make('requestedBy.name')->label('Requested By'),
                TextColumn::make('expected_transfer_date')->dateTime(),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                SelectFilter::make('status')->options(TransferStatus::class),
            ])
            ->recordActions([

                ViewAction::make(),
                EditAction::make()->visible(fn ($record) => $record->isPending()),
                DeleteAction::make()
                    ->visible(fn ($record) => $record->isPending() || $record->status === TransferStatus::CANCELLED->value),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('notes'),
                    ])
                    ->action(function ($record, array $data): void {
                        AssetTransferService::approveTransfer($record, auth()->user(), $data['notes'] ?? null);
                        Notification::make()->success()->title('Transfer approved')->send();
                    })
                    ->visible(fn ($record) => $record->isPending()),

                // Mark in transit (only for approved)
                Action::make('mark_in_transit')
                    ->label('Mark In Transit')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        TextInput::make('tracking_number'),
                    ])
                    ->action(function ($record, array $data): void {
                        AssetTransferService::markInTransit($record, auth()->user(), $data['tracking_number'] ?? null);
                        Notification::make()->success()->title('Transfer marked in transit')->send();
                    })
                    ->visible(fn ($record) => $record->isApproved()),

                // Complete transfer (only for in_transit)
                Action::make('complete')
                    ->label('Complete')
                    ->icon(Phosphor::CheckDuotone)
                    ->schema([
                        Textarea::make('verification_notes'),
                        KeyValue::make('verification_data')
                            ->label('Additional Verification'),
                    ])
                    ->action(function ($record, array $data): void {
                        AssetTransferService::completeTransfer(
                            $record,
                            auth()->user(),
                            $data['verification_data'] ?? null,
                            $data['verification_notes'] ?? null
                        );
                        Notification::make()->success()->title('Transfer completed')->send();
                    })
                    ->visible(fn ($record) => $record->isInTransit()),

                // Cancel (only for pending/approved)
                Action::make('cancel')
                    ->label('Cancel')
                    ->icon(Phosphor::ProhibitDuotone)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('reason')->required(),
                    ])
                    ->action(function ($record, array $data): void {
                        AssetTransferService::cancelTransfer($record, auth()->user(), $data['reason']);
                        Notification::make()->warning()->title('Transfer cancelled')->send();
                    })
                    ->visible(fn ($record) => ! $record->isCompleted() && ! $record->isCancelled()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
