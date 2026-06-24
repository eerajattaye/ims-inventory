<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Pages;

use App\Enums\V1\MaintenanceStatus;
use App\Filament\Resources\Inventory\MaintenanceRecords\MaintenanceRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMaintenanceRecord extends ViewRecord
{
    protected static string $resource = MaintenanceRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn($record) => $record->status === MaintenanceStatus::SCHEDULED),
        ];
    }
}
