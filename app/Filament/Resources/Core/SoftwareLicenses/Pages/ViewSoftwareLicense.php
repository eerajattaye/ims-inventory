<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Pages;

use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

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
