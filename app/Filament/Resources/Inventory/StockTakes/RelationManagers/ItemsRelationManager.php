<?php

namespace App\Filament\Resources\Inventory\StockTakes\RelationManagers;

use App\Models\V2\StockTakeItem;
use App\Services\V2\StockTakeService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('assetType.name')->label('Asset Type'),
                TextColumn::make('warehouse.name'),
                TextColumn::make('expected_quantity')->numeric(),
                TextColumn::make('counted_quantity')->numeric()->placeholder('Not counted'),
                TextColumn::make('variance')->numeric(),
                TextColumn::make('status')->badge(),
            ])
            ->recordActions([
                Action::make('count')->schema([
                    TextInput::make('counted_quantity')->integer()->minValue(0)->required(),
                    Textarea::make('notes'),
                ])->action(fn(StockTakeItem $record, array $data) => StockTakeService::recordCount($record, (int) $data['counted_quantity'], auth()->user(), $data['notes'] ?? null))
                    ->visible(fn(StockTakeItem $record): bool => $record->status === 'pending'),
                Action::make('approve')->requiresConfirmation()
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn(StockTakeItem $record) => StockTakeService::approveItem($record, auth()->user()))
                    ->visible(fn(StockTakeItem $record): bool => $record->isCounted()),
                Action::make('adjust')->requiresConfirmation()
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn(StockTakeItem $record) => StockTakeService::applyAdjustment($record, auth()->user()))
                    ->visible(fn(StockTakeItem $record): bool => $record->isApproved()),
            ]);
    }
}
