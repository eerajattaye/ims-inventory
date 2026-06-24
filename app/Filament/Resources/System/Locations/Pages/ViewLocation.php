<?php

namespace App\Filament\Resources\System\Locations\Pages;

use App\Filament\Resources\System\Locations\LocationResource;
use Filament\Resources\Pages\ViewRecord;

class ViewLocation extends ViewRecord
{
    protected static string $resource = LocationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
