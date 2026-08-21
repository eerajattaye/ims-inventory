<?php

namespace App\Filament\Resources\System\SlaDefinitions\Pages;

use App\Filament\Resources\System\SlaDefinitions\SlaDefinitionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSlaDefinition extends EditRecord
{
    protected static string $resource = SlaDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
