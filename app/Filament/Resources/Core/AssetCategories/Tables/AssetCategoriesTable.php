<?php

namespace App\Filament\Resources\Core\AssetCategories\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class AssetCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parentCategory.name')
                    ->label('Parent'),
                TextColumn::make('icon')
                    ->icon(fn (string $state): string => "heroicon-o-{$state}")
                    ->default(null),
                TextColumn::make('depreciation_life_years')
                    ->label('Life (years)')
                    ->sortable(),
                TextColumn::make('asset_types_count')
                    ->label('Asset Types')
                    ->counts('assetTypes')
                    ->sortable(),
                IconColumn::make('is_active')->boolean(),

            ])
            ->filters([
                TernaryFilter::make('is_active'),
                Filter::make('has_parent')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('parent_category_id')),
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
                        ->action(fn ($records) => $records->each->update(['is_active' => true])),
                    BulkAction::make('bulk_deactivate')
                        ->label('Deactivate')
                        ->action(fn ($records) => $records->each->update(['is_active' => false])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
