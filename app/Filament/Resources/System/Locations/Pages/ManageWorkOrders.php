<?php

namespace App\Filament\Resources\System\Locations\Pages;

use App\Filament\Resources\System\Locations\LocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;

class ManageWorkOrders extends ManageRelatedRecords
{
    protected static string $resource = LocationResource::class;
    protected static string $relationship = 'workOrders';

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
