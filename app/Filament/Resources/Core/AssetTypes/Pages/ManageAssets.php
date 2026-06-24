<?php

namespace App\Filament\Resources\Core\AssetTypes\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Filament\Resources\Core\AssetTypes\AssetTypeResource;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManageAssets extends ManageRelatedRecords
{
    protected static string $resource = AssetTypeResource::class;
    protected static string | BackedEnum | null $navigationIcon = Icons::ASSET;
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
