<?php

namespace App\Filament\Resources\Core\AssetComponents\Pages;

use App\Filament\Resources\Core\AssetComponents\AssetComponentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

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
