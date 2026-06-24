<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Pages;

use App\Filament\Resources\Operation\ProcurementOrders\ProcurementOrderResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProcurementOrder extends ViewRecord
{
    protected static string $resource = ProcurementOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
