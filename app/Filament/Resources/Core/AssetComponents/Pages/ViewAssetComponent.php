<?php

namespace App\Filament\Resources\Core\AssetComponents\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Core\AssetComponents\AssetComponentResource;

class ViewAssetComponent extends ViewRecord
{
    protected static string $resource = AssetComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
