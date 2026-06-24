<?php

namespace App\Filament\Resources\Core\AssetComponents\Tables;

use App\Enums\V1\AssetComponentStatus;
use App\Models\V1\AssetComponent;
use App\Services\V1\AssetComponentService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class AssetComponentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset.name')->label('Asset')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('manufacturer'),
                TextColumn::make('model'),
                TextColumn::make('capacity')->suffix(fn($record) => $record->capacity_unit ? " {$record->capacity_unit}" : ''),
                TextColumn::make('status')->badge(),
                TextColumn::make('warranty_end_date')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('asset_id')
                    ->label('Asset')
                    ->relationship(
                        name: 'asset',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->where('is_active', true)
                    )
                    ->native(false),
                SelectFilter::make('status')
                    ->options(AssetComponentStatus::class)
                    ->native(false),
                Filter::make('warranty_expiring_soon')
                    ->label('Warranty Expiring < 30 days')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('warranty_end_date')
                        ->whereDate('warranty_end_date', '<=', now()->addDays(30))
                        ->whereDate('warranty_end_date', '>=', now())),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                    Action::make('mark_failed')
                        ->label('Mark Failed')
                        ->icon('heroicon-o-exclamation-triangle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($record): void {
                            AssetComponentService::markFailed($record);
                            Notification::make()
                                ->danger()
                                ->title('Component marked as failed')
                                ->send();
                        })
                        ->visible(fn($record) => $record->status !== AssetComponentStatus::FAILED->value),
                    Action::make('mark_replaced')
                        ->label('Mark Replaced')
                        ->icon('heroicon-o-arrow-path')
                        ->requiresConfirmation()
                        ->schema([
                            Select::make('replacement_component_id')
                                ->label('New Component')
                                ->options(function ($record) {
                                    return AssetComponent::where('asset_id', $record->asset_id)
                                        ->where('id', '!=', $record->id)
                                        ->pluck('name', 'id');
                                })
                                ->required(),
                        ])
                        ->action(function ($record, array $data): void {
                            AssetComponentService::markReplace($record, (int) $data['replacement_component_id']);
                            Notification::make()
                                ->success()
                                ->title('Component replaced')
                                ->send();
                        })
                        ->visible(fn($record) => in_array($record->status->value, ['operational', 'degraded', 'failed'])),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_mark_failed')
                        ->label('Mark as Failed')
                        ->action(function ($records) {
                            $records->each(fn($record) => AssetComponentService::markFailed($record));
                            Notification::make()
                                ->danger()
                                ->title('Components marked as failed')
                                ->send();
                        })
                        ->icon('heroicon-o-exclamation-triangle')
                        ->color('danger'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
