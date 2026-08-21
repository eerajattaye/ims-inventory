<?php

namespace App\Filament\Resources\Inventory\InventoryTransactions\Tables;

use App\Enums\V2\InventoryTransactionType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class InventoryTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime(config('ims.dateTimeFormat'))
                    ->sortable(),
                TextColumn::make('transaction_type')->label('Type')->badge(),
                TextColumn::make('warehouse.name')->label('Warehouse')->searchable(),
                TextColumn::make('assetType.name')->label('Asset Type')->searchable(),
                TextColumn::make('quantity')
                    ->numeric()
                    ->color(fn ($state, $record) => in_array($record->transaction_type,
                        ['receive', 'adjustment_add', 'return']) ? 'success' : 'danger'),
                TextColumn::make('quantity_before')
                    ->numeric()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('quantity_after')
                    ->numeric()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('reference_number')->searchable()->toggleable(),
                TextColumn::make('performedByUser.name')->label('Performed By')->searchable(),
            ])
            ->filters([
                SelectFilter::make('transaction_type')
                    ->label('Type')
                    ->options(InventoryTransactionType::class),
                SelectFilter::make('warehouse_id')
                    ->label('Warehouse')
                    ->relationship('warehouse', 'name'),
                SelectFilter::make('asset_type_id')
                    ->label('Asset Type')
                    ->relationship('assetType', 'name'),
                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('from_date'),
                        DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['to_date'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}
