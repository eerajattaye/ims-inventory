<?php

namespace App\Filament\Resources\Core\AssetAccessories\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Core\AssetAccessories\AssetAccessoryResource;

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
