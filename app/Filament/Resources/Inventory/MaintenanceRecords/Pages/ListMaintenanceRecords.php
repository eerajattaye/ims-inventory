<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Pages;

use App\Filament\Resources\Inventory\MaintenanceRecords\MaintenanceRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceRecords extends ListRecords
{
    protected static string $resource = MaintenanceRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Maintenance Record'),
        ];
    }
}
