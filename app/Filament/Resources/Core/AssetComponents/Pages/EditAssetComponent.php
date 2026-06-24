<?php

namespace App\Filament\Resources\Core\AssetComponents\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Core\AssetComponents\AssetComponentResource;

class EditAssetComponent extends EditRecord
{
    protected static string $resource = AssetComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
