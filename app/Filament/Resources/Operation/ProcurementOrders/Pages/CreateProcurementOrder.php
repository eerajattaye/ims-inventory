<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Pages;

use App\Filament\Resources\Operation\ProcurementOrders\ProcurementOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProcurementOrder extends CreateRecord
{
    protected static string $resource = ProcurementOrderResource::class;
}
