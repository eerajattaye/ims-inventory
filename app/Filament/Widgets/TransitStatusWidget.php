<?php

namespace App\Filament\Widgets;

use App\Enums\Icons;
use App\Enums\V1\InventoryTransferStatus;
use App\Filament\Resources\Inventory\InventoryTransfers\InventoryTransferResource;
use App\Models\V1\InventoryTransfer;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TransitStatusWidget extends TableWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 5;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => InventoryTransfer::whereIn('status', [
                InventoryTransferStatus::IN_TRANSIT->value,
                InventoryTransferStatus::APPROVED->value,
            ])
                ->with(['assetType', 'fromWarehouse', 'toWarehouse', 'requestedBy'])
                ->orderBy('expected_delivery_date'))
            ->columns([
                TextColumn::make('assetType.name')->label('Asset Type'),
                TextColumn::make('quantity'),
                TextColumn::make('fromWarehouse.name')->label('From'),
                TextColumn::make('toWarehouse.name')->label('To'),
                TextColumn::make('status')->badge(),
                TextColumn::make('tracking_number')->label('Tracking #'),
                TextColumn::make('expected_delivery_date')->date()
                    ->sortable(),
                TextColumn::make('days_remaining')
                    ->label('Days Left')
                    ->state(fn ($record) => $record->getDaysRemainingAttribute())
                    ->numeric()
                    ->color(fn ($state) => $state <= 2 ? 'danger' : 'success'),
                IconColumn::make('is_delayed')
                    ->label('Delayed')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->trueColor('danger')
                    ->state(fn ($record) => $record->isDelayed()),
            ])
            ->filters([
               SelectFilter::make('status')
                    ->options([
                        InventoryTransferStatus::APPROVED->value => 'Approved',
                        InventoryTransferStatus::IN_TRANSIT->value => 'In Transit',
                    ]),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->icon(Icons::VIEW)
                    ->url(fn ($record): string => InventoryTransferResource::getUrl('view', ['record' => $record->id])),
                Action::make('complete')
                    ->label('Complete')
                    ->icon(Icons::CHECKS)
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        \App\Services\V1\InventoryTransferService::completeTransfer($record, auth()->user());
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Transfer Completed')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->isInTransit()),
            ])
            ->paginated(false)
            ->heading('In-Transit & Approved Transfers');
    }
}
