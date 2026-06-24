<?php

namespace App\Filament\Resources\Inventory\Warranties\Pages;

use App\Filament\Resources\Inventory\Warranties\WarrantyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWarranty extends ViewRecord
{
    protected static string $resource = WarrantyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
