<?php

namespace App\Filament\Resources\Inventory\StockTakes;

use App\Filament\Resources\Inventory\StockTakes\Pages\CreateStockTake;
use App\Filament\Resources\Inventory\StockTakes\Pages\ListStockTakes;
use App\Filament\Resources\Inventory\StockTakes\Pages\ViewStockTake;
use App\Filament\Resources\Inventory\StockTakes\RelationManagers\ItemsRelationManager;
use App\Models\V2\StockTake;
use App\Services\V2\StockTakeService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class StockTakeResource extends Resource
{
    protected static ?string $model = StockTake::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;
    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            Select::make('type')->options(['full' => 'Full', 'cycle' => 'Cycle', 'spot' => 'Spot'])->required()->default('cycle'),
            Select::make('warehouse_id')->relationship('warehouse', 'name')->searchable()->preload(),
            Select::make('asset_type_id')->relationship('assetType', 'name')->searchable()->preload(),
            DatePicker::make('scheduled_date')->required()->default(now()),
            Select::make('assigned_to')->relationship('assignedTo', 'name')->searchable()->preload(),
            Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('warehouse.name')->placeholder('All warehouses'),
                TextColumn::make('items_count')->counts('items')->label('Items'),
                TextColumn::make('scheduled_date')->date()->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(['planned' => 'Planned', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])])
            ->recordActions([
                Action::make('start')->requiresConfirmation()
                    ->action(fn(StockTake $record) => StockTakeService::startStockTake($record))
                    ->visible(fn(StockTake $record): bool => $record->isPlanned()),
                Action::make('auto_approve')->label('Auto Approve')
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn(StockTake $record) => StockTakeService::autoApproveItems($record))
                    ->visible(fn(StockTake $record): bool => $record->isInProgress()),
                Action::make('complete')->requiresConfirmation()
                    ->authorize(fn(): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->action(fn(StockTake $record) => StockTakeService::completeStockTake($record))
                    ->visible(fn(StockTake $record): bool => $record->isInProgress()),
            ]);
    }

    public static function getRelations(): array
    {
        return [ItemsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockTakes::route('/'),
            'create' => CreateStockTake::route('/create'),
            'view' => ViewStockTake::route('/{record}'),
        ];
    }
}
