<?php

namespace App\Filament\Resources\Core\AssetTypes\Tables;

use Filament\Tables\Table;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use Illuminate\Contracts\Database\Eloquent\Builder;

class AssetTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('category.name'),
                TextColumn::make('manufacturer'),
                TextColumn::make('model'),
                TextColumn::make('default_purchase_cost')
                    ->money(config('ims.finance.currency')),
                IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_active'),
                Filter::make('has_assets')
                    ->query(fn(Builder $query): Builder => $query->has('assets')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_activate')
                        ->label('Activate')
                        ->icon(Heroicon::OutlinedCheck)
                        ->action(fn($records) => $records->each->update(['is_active' => true]))
                        ->color('success'),
                    BulkAction::make('bulk_deactivate')
                        ->icon(Heroicon::OutlinedXMark)
                        ->label('Deactivate')
                        ->action(fn($records) => $records->each->update(['is_active' => false]))
                        ->color('danger'),
//                    DeleteBulkAction::make(),
//                    ForceDeleteBulkAction::make(),
//                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
