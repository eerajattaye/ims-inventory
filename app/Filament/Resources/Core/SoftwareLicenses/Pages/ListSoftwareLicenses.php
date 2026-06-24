<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;

class ListSoftwareLicenses extends ListRecords
{
    protected static string $resource = SoftwareLicenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('License'),
        ];
    }
}
