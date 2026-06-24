<?php

namespace App\Filament\Resources\System\Alerts\Pages;

use App\Filament\Resources\System\Alerts\AlertResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAlert extends ViewRecord
{
    protected static string $resource = AlertResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
