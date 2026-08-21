<?php

namespace App\Filament\Resources\Operation\WorkOrders\Pages;

use App\Enums\V1\WorkOrderStatus;
use App\Filament\Resources\Operation\WorkOrders\WorkOrderResource;
use App\Services\V1\DocumentNumberService;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkOrder extends CreateRecord
{
    protected static string $resource = WorkOrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['work_order_number'] = DocumentNumberService::next('work_order', 'WO');
        $data['status'] = WorkOrderStatus::DRAFT->value;

        return $data;
    }
}
