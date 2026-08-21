<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Pages;

use App\Filament\Resources\Operation\ProcurementOrders\ProcurementOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProcurementOrders extends ListRecords
{
    protected static string $resource = ProcurementOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Procurements'),
        ];
    }
}
