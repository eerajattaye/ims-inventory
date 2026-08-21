<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Tables;

use App\Enums\V1\ProcurementOrderStatus;
use App\Enums\V1\ProcurementOrderType;
use App\Models\V1\ProcurementOrder;
use App\Services\V1\ProcurementOrderService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class ProcurementOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vendor.name'),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('total_cost')
                    ->money(config('ims.finance.currency'))
                    ->sortable(),
                TextColumn::make('order_date')
                    ->date(),
                TextColumn::make('expected_delivery_date')
                    ->date(),
                IconColumn::make('is_fully_received')
                    ->label('Fully Received')
                    ->boolean()
                    ->getStateUsing(fn (ProcurementOrder $record): bool => $record->items()->where('status', '!=', 'received')->doesntExist()),
            ])
            ->filters([
                SelectFilter::make('type')->options(ProcurementOrderType::class),
                SelectFilter::make('status')->options(ProcurementOrderStatus::class),
                SelectFilter::make('vendor_id')->relationship('vendor', 'name'),
                Filter::make('order_date')
                    ->schema([
                        DatePicker::make('from'),
                        DatePicker::make('to'),
                    ])->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('order_date', '>=', $date))
                            ->when($data['to'], fn ($q, $date) => $q->whereDate('order_date', '<=', $date));
                    }),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('submit')
                    ->label('Submit')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->action(fn (ProcurementOrder $record) => $record->submit())
                    ->visible(fn (ProcurementOrder $record): bool => $record->status === ProcurementOrderStatus::DRAFT),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-badge')
                    ->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn (ProcurementOrder $record) => $record->approve(auth()->user()))
                    ->visible(fn (ProcurementOrder $record): bool => $record->status === ProcurementOrderStatus::SUBMITTED),
                Action::make('mark_as_ordered')
                    ->label('Mark Ordered')
                    ->icon('heroicon-o-truck')
                    ->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn (ProcurementOrder $record) => $record->markAsOrdered())
                    ->visible(fn (ProcurementOrder $record): bool => $record->status === ProcurementOrderStatus::APPROVED),
                Action::make('receive_items')
                    ->label('Receive')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->modalWidth('md')
                    ->schema(function (ProcurementOrder $record) {
                        $items = [];
                        foreach ($record->items as $item) {
                            if ($item->quantity_received < $item->quantity_ordered) {
                                $items[] = TextInput::make("item_{$item->id}")
                                    ->label($item->assetType->name)
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->maxValue($item->quantity_ordered - $item->quantity_received)
                                    ->required();
                            }
                        }

                        return $items;
                    })
                    ->action(function (ProcurementOrder $record, array $data): void {
                        try {
                            ProcurementOrderService::receiveItem($record, $data);
                            Notification::make()->success()->title('Items received and inventory updated')->send();
                        } catch (\Exception $e) {
                            Log::error('Failed to receive ordered item', ['error:' => $e->getMessage()]);
                            Notification::make()
                                ->danger()
                                ->title('Failed to receive items')
                                ->body($e->getMessage())
                                ->send()
                                ->persistent();
                        }
                    })
                    ->visible(fn (ProcurementOrder $record): bool => in_array($record->status, [ProcurementOrderStatus::ORDERED, ProcurementOrderStatus::PARTIALLY_RECEIVED], true)),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_approve')
                        ->label('Approve')
                        ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                        ->action(fn ($records) => $records
                            ->filter(fn (ProcurementOrder $record): bool => $record->status === ProcurementOrderStatus::SUBMITTED)
                            ->each(fn (ProcurementOrder $record) => $record->approve(auth()->user()))),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
