<?php

namespace App\Filament\Widgets;

use App\Models\V1\InventoryStock;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockWidget extends TableWidget
{
    protected static ?int $sort = 3;
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => InventoryStock::query()->whereRaw('quantity_on_hand <= reorder_point')
        ->with(['warehouse', 'assetType'])
        ->latest('updated_at'))
            ->columns([
                TextColumn::make('assetType.name')
                    ->label('Asset Type')
                    ->searchable(),
                TextColumn::make('warehouse.name')
                    ->label('Warehouse'),
                TextColumn::make('quantity_on_hand')
                    ->label('On Hand'),
                TextColumn::make('reorder_point'),
                TextColumn::make('quantity_available')
                    ->label('Available')
                    ->color(fn ($state) => $state <= 0 ? 'danger' : 'warning'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->heading('Items Below Reorder Point')
            ->defaultSort('quantity_available', 'asc');
    }
}
