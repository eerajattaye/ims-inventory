<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;

class CreateSoftwareLicense extends CreateRecord
{
    protected static string $resource = SoftwareLicenseResource::class;
}
