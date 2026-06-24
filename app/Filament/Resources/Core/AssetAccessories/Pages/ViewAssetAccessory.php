<?php

namespace App\Filament\Resources\Core\AssetAccessories\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Core\AssetAccessories\AssetAccessoryResource;

class ViewAssetAccessory extends ViewRecord
{
    protected static string $resource = AssetAccessoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
