<?php

namespace App\Filament\Resources\System\Locations\Tables;

use App\Enums\V1\LocationType;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class LocationsTable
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
                TextColumn::make('type')->badge(),
                TextColumn::make('parentLocation.name')->label('Parent'),
                TextColumn::make('city'),
                TextColumn::make('state'),
                TextColumn::make('country'),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->options(LocationType::class),
                TernaryFilter::make('is_active'),
                Filter::make('has_parent')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('parent_location_id')),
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
                        ->action(fn($records) => $records->each->update(['is_active' => true])),
                    BulkAction::make('bulk_deactivate')
                        ->label('Deactivate')
                        ->action(fn($records) => $records->each->update(['is_active' => false])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
