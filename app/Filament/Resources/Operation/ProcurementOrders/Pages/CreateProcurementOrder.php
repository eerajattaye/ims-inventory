<?php

namespace App\Filament\Resources\Operation\ProcurementOrders\Pages;

use App\Enums\V1\ProcurementOrderStatus;
use App\Filament\Resources\Operation\ProcurementOrders\ProcurementOrderResource;
use App\Services\V1\DocumentNumberService;
use Filament\Resources\Pages\CreateRecord;

class CreateProcurementOrder extends CreateRecord
{
    protected static string $resource = ProcurementOrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['order_number'] = DocumentNumberService::next('procurement_order', 'PO');
        $data['status'] = ProcurementOrderStatus::DRAFT->value;

        return $data;
    }
}
