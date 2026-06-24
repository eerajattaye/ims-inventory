<?php

namespace App\Filament\Resources\Operation\WorkOrders\Pages;

use App\Filament\Resources\Operation\WorkOrders\WorkOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkOrder extends CreateRecord
{
    protected static string $resource = WorkOrderResource::class;
}
