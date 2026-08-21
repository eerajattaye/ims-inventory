<?php

namespace App\Filament\Resources\Core\AssetAccessories\Pages;

use App\Filament\Resources\Core\AssetAccessories\AssetAccessoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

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
