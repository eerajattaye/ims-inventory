<?php

namespace App\Filament\Resources\System\Locations\Pages;

use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Filament\Resources\System\Locations\LocationResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManageAssets extends ManageRelatedRecords
{
    protected static string $resource = LocationResource::class;
    protected static string $relationship = 'assets';

    public function table(Table $table): Table
    {
        return $table
            ->columns(AssetsTable::getTableColumns())
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
