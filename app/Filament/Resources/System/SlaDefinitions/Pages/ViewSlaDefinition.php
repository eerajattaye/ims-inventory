<?php

namespace App\Filament\Resources\System\SlaDefinitions\Pages;

use App\Filament\Resources\System\SlaDefinitions\SlaDefinitionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSlaDefinition extends ViewRecord
{
    protected static string $resource = SlaDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
