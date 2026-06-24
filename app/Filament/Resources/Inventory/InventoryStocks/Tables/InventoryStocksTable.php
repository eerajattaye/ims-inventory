<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Tables;

use App\Enums\V2\InventoryTransactionType;
use App\Models\V1\AssetType;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Services\V1\InventoryService;
use App\Services\V1\InventoryTransferService;
use Devletes\FilamentProgressBar\Infolists\Components\ProgressBarEntry;
use Devletes\FilamentProgressBar\Tables\Columns\ProgressBarColumn;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class InventoryStocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('warehouse.name')
                    ->label('Warehouse')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('assetType.name')
                    ->label('Asset Type')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity_on_hand')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('quantity_reserved')
                    ->numeric(),
                ProgressBarColumn::make('quantity_available')
                    ->label('Available')
                    ->getStateUsing(fn($record) => [
                        'progress' => $record->quantity_available,
                        'total' => 100,
                    ]),
                //                TextColumn::make('quantity_available')
//                    ->numeric()
//                    ->color(fn($state) => $state <= 0 ? 'danger' : 'success'),
                TextColumn::make('reorder_point')
                    ->numeric(),
                TextColumn::make('unit_cost')
                    ->money(config('ims.finance.currency')),
                TextColumn::make('bin_location'),
                IconColumn::make('is_below_reorder')
                    ->label('Reorder Needed')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->trueColor('danger')
                    ->getStateUsing(fn(InventoryStock $record): bool => $record->isBelowReorderPoint()),
            ])
            ->filters([
                SelectFilter::make('warehouse_id')
                    ->label('Warehouse')
                    ->relationship('warehouse', 'name'),
                SelectFilter::make('asset_type_id')
                    ->label('Asset Type')
                    ->relationship('assetType', 'name'),
                Filter::make('below_reorder')
                    ->label('Below Reorder Point')
                    ->query(fn(Builder $query): Builder => $query->whereRaw('quantity_on_hand <= reorder_point')),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('receive')
                        ->label('Receive')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->schema([
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1),
                            Textarea::make('reason'),
                            TextInput::make('reference_number'),
                        ])
                        ->action(function (InventoryStock $record, array $data): void {
                            InventoryService::adjust($record, InventoryTransactionType::RECEIVE->value, $data['quantity'], [
                                'reason' => $data['reason'],
                                'reference_number' => $data['reference_number'],
                                'performed_by' => auth()->id(),
                            ]);
                            Notification::make()
                                ->success()
                                ->title('Stock received')
                                ->body("Added {$data['quantity']} units to {$record->assetType->name}")
                                ->send();
                        })->modalWidth('lg'),
                    Action::make('issue')
                        ->label('Issue')
                        ->icon('heroicon-o-arrow-up-tray')
                        ->requiresConfirmation()
                        ->schema([
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->maxValue(fn(InventoryStock $record) => $record->quantity_available),
                            Textarea::make('reason'),
                            // Select::make('work_order_id')
                            //     ->relationship('workOrder', 'work_order_number')
                            //     ->nullable(),
                        ])
                        ->action(function (InventoryStock $record, array $data): void {
                            InventoryService::adjust(
                                $record,
                                InventoryTransactionType::ISSUE->value,
                                $data['quantity'],
                                [
                                    'reason' => $data['reason'],
                                    // 'work_order_id' => $data['work_order_id'] ?? null,
                                    'performed_by' => auth()->id(),
                                ]
                            );
                            Notification::make()
                                ->success()
                                ->title('Stock issued')
                                ->body("Removed {$data['quantity']} units from {$record->assetType->name}")
                                ->send();
                        })->visible(fn(InventoryStock $record): bool => $record->quantity_available > 0),
                    Action::make('reserve')
                        ->label('Reserve')
                        ->icon('heroicon-o-lock-closed')
                        ->modalWidth('lg')
                        ->schema([
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->maxValue(fn(InventoryStock $record) => $record->quantity_available),
                        ])
                        ->action(function (InventoryStock $record, array $data): void {
                            $record->reserve($data['quantity']);
                            Notification::make()
                                ->success()
                                ->title('Stock reserved')
                                ->body("Reserved {$data['quantity']} units of {$record->assetType->name}")
                                ->send();
                        })->visible(fn(InventoryStock $record): bool => $record->quantity_available > 0),
                    Action::make('release_reservation')
                        ->label('Release Reservation')
                        ->icon('heroicon-o-lock-open')
                        ->modalWidth('lg')
                        ->schema([
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->maxValue(fn(InventoryStock $record) => $record->quantity_reserved),
                        ])
                        ->action(function (InventoryStock $record, array $data): void {
                            $record->releaseReservation($data['quantity']);
                            Notification::make()
                                ->success()
                                ->title('Reservation released')
                                ->body("Released {$data['quantity']} units of {$record->assetType->name}")
                                ->send();
                        })->visible(fn(InventoryStock $record): bool => $record->quantity_reserved > 0),
                    Action::make('request_transfer')
                        ->modalWidth('lg')
                        ->label('Transfer')
                        ->icon('heroicon-o-arrows-right-left')
                        ->schema([
                            Select::make('to_warehouse_id')
                                ->label('Destination Warehouse')
                                ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                                ->required(),
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->maxValue(fn(InventoryStock $record) => $record->quantity_available),
                            Textarea::make('reason')->required(),
                            TextInput::make('transfer_cost')->numeric()->prefix(config('ims.finance.currency')),
                            TextInput::make('carrier'),
                        ])
                        ->action(function ($record, array $data): void {
                            $toWarehouse = InventoryWarehouse::find($data['to_warehouse_id']);
                            InventoryTransferService::requestTransfer(
                                $record,
                                $toWarehouse,
                                $data['quantity'],
                                $data['reason'],
                                null,
                                $data['transfer_cost'] ?? null,
                                $data['carrier'] ?? null
                            );
                            Notification::make()->success()->title('Transfer request submitted')->send();
                        })->visible(fn(InventoryStock $record): bool => $record->quantity_available > 0),
                    ViewAction::make(),
                    EditAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_adjust_reorder')
                        ->label('Set Reorder Point')
                        ->schema([
                            TextInput::make('reorder_point')
                                ->numeric()
                                ->required(),
                        ])
                        ->action(fn($records, array $data) => $records->each->update(['reorder_point' => $data['reorder_point']])),
                ]),
            ]);
    }
}
