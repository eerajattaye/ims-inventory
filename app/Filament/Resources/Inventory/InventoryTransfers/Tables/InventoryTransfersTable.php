<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Tables;

use Closure;
use Exception;
use App\Enums\Icons;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use App\Models\V1\AssetType;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkAction;
use App\Models\V1\InventoryStock;
use Filament\Tables\Filters\Filter;
use App\Models\V1\InventoryTransfer;
use Filament\Forms\Components\Select;
use App\Models\V1\InventoryWarehouse;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use App\Enums\V1\InventoryTransferStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Services\V1\InventoryTransferService;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class InventoryTransfersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Request Date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('assetType.name')
                    ->label('Asset Type')
                    ->searchable(),
                TextColumn::make('fromWarehouse.name')
                    ->label('From'),
                TextColumn::make('toWarehouse.name')
                    ->label('To'),
                TextColumn::make('quantity')
                    ->numeric(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('requestedBy.name')
                    ->label('Requested By'),
                TextColumn::make('expected_delivery_date')
                    ->date(),
                TextColumn::make('actual_delivery_date')
                    ->date(),
                IconColumn::make('is_reconciled')
                    ->label('Reconciled')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->trueColor('success')
                    ->falseIcon('heroicon-o-clock')
                    ->falseColor('warning'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(InventoryTransferStatus::class),
                SelectFilter::make('from_warehouse_id')
                    ->relationship('fromWarehouse', 'name'),
                SelectFilter::make('to_warehouse_id')
                    ->relationship('toWarehouse', 'name'),
                TernaryFilter::make('is_reconciled')
                    ->label('Reconciliation Status')
                    ->placeholder('All Transfers')
                    ->trueLabel('Reconciled')
                    ->falseLabel('Pending Reconciliation'),
                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('from_date'),
                        DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['to_date'], fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(function (InventoryTransfer $record) {
                        InventoryTransferService::approveTransfer($record, auth()->user());
                        Notification::make()->success()->title('Transfer Approved')->send();
                    })
                    ->visible(fn($record) => $record->isPending()),

                Action::make('reject')
                    ->label('Reject')
                    ->icon(Icons::PROHIBIT)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->schema([
                        Textarea::make('reason')->required(),
                    ])
                    ->action(function (InventoryTransfer $record, array $data) {
                        InventoryTransferService::rejectTransfer($record, auth()->user(), $data['reason']);
                        Notification::make()
                            ->danger()
                            ->title('Transfer Rejected')
                            ->send();
                    })
                    ->visible(fn($record) => $record->isPending()),

                Action::make('mark_in_transit')
                    ->label('Mark In Transit')
                    ->icon('heroicon-o-truck')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->schema([
                        TextInput::make('tracking_number'),
                    ])
                    ->action(function (InventoryTransfer $record, array $data) {
                        InventoryTransferService::markInTransit($record, auth()->user(), $data['tracking_number'] ?? null);
                        Notification::make()
                            ->success()
                            ->title('Transfer Marked In Transit')
                            ->send();
                    })
                    ->visible(fn($record) => $record->isApproved()),

                Action::make('complete')
                    ->label('Complete')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (InventoryTransfer $record) {
                        InventoryTransferService::completeTransfer($record, auth()->user());
                        Notification::make()
                            ->success()
                            ->title('Transfer Completed')
                            ->send();
                    })
                    ->visible(fn($record) => $record->isInTransit()),

                Action::make('cancel')
                    ->label('Cancel')
                    ->icon(Icons::PROHIBIT)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('reason')->required(),
                    ])
                    ->action(function (InventoryTransfer $record, array $data) {
                        InventoryTransferService::cancelTransfer($record, auth()->user(), $data['reason']);
                        Notification::make()
                            ->warning()
                            ->title('Transfer Cancelled')
                            ->send();
                    })
                    ->visible(fn($record) => !$record->isCompleted() && !$record->isRejected()),
                Action::make('reconcile')
                    ->label('Reconcile')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->schema([
                       TextInput::make('received_quantity')
                            ->label('Received Quantity')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->default(fn (InventoryTransfer $record) => $record->received_quantity ?? $record->quantity),
                       Toggle::make('is_reconciled')
                            ->label('Mark as Reconciled')
                            ->default(true),
                       Textarea::make('reconciliation_notes')
                            ->label('Reconciliation Notes')
                            ->rows(2)
                            ->placeholder('Any discrepancies or notes about the receipt...'),
                    ])
                    ->action(function (InventoryTransfer $record, array $data) {
                        $record->update([
                            'received_quantity' => $data['received_quantity'],
                            'is_reconciled' => $data['is_reconciled'] ?? true,
                            'reconciled_at' => now(),
                            'reconciled_by' => auth()->id(),
                            'reconciliation_notes' => $data['reconciliation_notes'] ?? null,
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Transfer Reconciled')
                            ->body("Transfer has been reconciled successfully.")
                            ->send();
                    })
                    ->visible(fn (InventoryTransfer $record) =>
                        $record->isCompleted() && !$record->isReconciled()
                    )
            ])
            ->toolbarActions([

                BulkAction::make('bulk_approve')
                    ->label('Approve Selected')
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(function ($records) {
                        try {
                            $records->each(fn($record) => InventoryTransferService::approveTransfer($record, auth()->user()));
                        } catch (Exception $e) {
                            Notification::make()
                                ->title('Error')
                                ->body($e->getMessage())
                                ->danger()
                                ->send()
                                ->persistent();
                        }
                    })->icon(Icons::CHECKS),
                Action::make('bulk_transfer')
                    ->label('Bulk Transfer')
                    ->icon('heroicon-o-arrows-right-left')
                    ->color('primary')
                    ->schema([
                        Repeater::make('items')
                            ->label('Transfer Items')
                            ->compact()
                            ->table([
                                Repeater\TableColumn::make('Asset Type'),
                                Repeater\TableColumn::make('From Warehouse'),
                                Repeater\TableColumn::make('Qty')->width('100px'),
                                Repeater\TableColumn::make('To Warehouse'),
                            ])
                            ->schema([
                                Select::make('asset_type_id')
                                    ->label('Asset Type')
                                    ->options(AssetType::where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get, $livewire) {
                                        if ($state) {
                                            // Find warehouses that have this asset type in stock
                                            $availableWarehouses = InventoryStock::where('asset_type_id', $state)
                                                ->where('quantity_on_hand', '>', 0)
                                                ->with('warehouse')
                                                ->get()
                                                ->pluck('warehouse.id', 'warehouse.name')
                                                ->toArray();

                                            // Store available warehouses for the from_warehouse field to use
                                            $set('available_from_warehouses', $availableWarehouses);

                                            // Optionally auto-select the first available warehouse
                                            if (!empty($availableWarehouses)) {
                                                $set('from_warehouse_id', array_key_first($availableWarehouses));
                                            }
                                        }
                                    }),
                                Select::make('from_warehouse_id')
                                    ->label('Source Warehouse')
                                    ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                   ->helperText(function (callable $get) {
                                        $assetTypeId = $get('asset_type_id');
                                        $fromWarehouseId = $get('from_warehouse_id');
                                        if ($assetTypeId && $fromWarehouseId) {
                                            $stock = InventoryStock::where('warehouse_id', $fromWarehouseId)
                                                ->where('asset_type_id', $assetTypeId)
                                                ->first();
                                            $available = $stock?->quantity_available ?? 0;
                                            return "📦 Available stock: {$available} units";
                                        }
                                        return 'Select asset type and warehouse to see available stock';
                                    }),
                                TextInput::make('quantity')
                                    ->label('Quantity')
                                    ->numeric()
                                    ->required()
                                    ->minValue(1)
                                ,
                                Select::make('to_warehouse_id')
                                    ->label('Destination Warehouse')
                                    ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->rules([
                                        fn(Get $get) => static function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                            $fromLocationId = $get('from_warehouse_id');
                                            $toLocationId = $get('to_warehouse_id');

                                            if ($fromLocationId && $toLocationId && $fromLocationId === $toLocationId) {
                                                $fail('Destination warehouse cannot be the same as the asset\'s current warehouse.');
                                            }
                                        },
                                    ]),
                            ])
                            ->columns(4)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(10)
                            ->reorderable(false),
                        Textarea::make('reason')
                            ->label('Transfer Reason (applies to all items)')
                            ->required()
                            ->rows(3),
                        DatePicker::make('expected_delivery_date')
                            ->label('Expected Delivery Date'),
                    ])
                    ->action(function (array $data) {
                        try {
                            $transfers = InventoryTransferService::bulkRequestTransfer(
                                items: $data['items'],
                                reason: $data['reason'],
                                expectedDeliveryDate: $data['expected_delivery_date'] ?? null
                            );

                            Notification::make()
                                ->success()
                                ->title('Bulk Transfer Initiated')
                                ->body(count($transfers) . ' transfer(s) have been created successfully.')
                                ->send();

                        } catch (Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Bulk Transfer Failed')
                                ->body($e->getMessage())
                                ->send();
                        }
                    })
                    ->modalWidth('7xl'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
