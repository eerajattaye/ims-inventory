<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Pages;

use App\Enums\V1\MaintenanceStatus;
use App\Filament\Resources\Inventory\MaintenanceRecords\MaintenanceRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMaintenanceRecord extends EditRecord
{
    protected static string $resource = MaintenanceRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->visible(fn($record) => $record->status === MaintenanceStatus::SCHEDULED),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
