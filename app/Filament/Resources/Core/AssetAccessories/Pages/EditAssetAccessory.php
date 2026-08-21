<?php

namespace App\Filament\Resources\Core\AssetAccessories\Pages;

use App\Filament\Resources\Core\AssetAccessories\AssetAccessoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAssetAccessory extends EditRecord
{
    protected static string $resource = AssetAccessoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
