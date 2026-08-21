<?php

namespace App\Filament\Resources\System\SlaDefinitions\Pages;

use App\Filament\Resources\System\SlaDefinitions\SlaDefinitionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSlaDefinitions extends ListRecords
{
    protected static string $resource = SlaDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
