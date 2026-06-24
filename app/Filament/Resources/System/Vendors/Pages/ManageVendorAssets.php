<?php

namespace App\Filament\Resources\System\Vendors\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Filament\Resources\System\Vendors\VendorResource;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManageVendorAssets extends ManageRelatedRecords
{
    protected static string $resource = VendorResource::class;
    protected static string $relationship = 'assets';
    protected static string|BackedEnum|null $navigationIcon = Icons::ASSET;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns(AssetsTable::getTableColumns())
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->modifyQueryUsing(fn(Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
