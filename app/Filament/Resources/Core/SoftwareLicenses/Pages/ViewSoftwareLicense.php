<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;

class ViewSoftwareLicense extends ViewRecord
{
    protected static string $resource = SoftwareLicenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
