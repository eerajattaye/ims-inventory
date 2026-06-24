<?php

namespace App\Filament\Resources\System\Departments\Pages;

use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Filament\Resources\System\Departments\DepartmentResource;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManageAsset extends ManageRelatedRecords
{
    protected static string $resource = DepartmentResource::class;
    protected static string $relationship = 'assets';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns(AssetsTable::getTableColumns())
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
