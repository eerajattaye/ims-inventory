<?php

namespace App\Filament\Resources\System\Vendors\Pages;

use App\Filament\Resources\System\Vendors\VendorResource;
use Filament\Resources\Pages\ViewRecord;

class ViewVendor extends ViewRecord
{
    protected static string $resource = VendorResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
