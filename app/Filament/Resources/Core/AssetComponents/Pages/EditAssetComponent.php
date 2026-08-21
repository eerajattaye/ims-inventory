<?php

namespace App\Filament\Resources\Core\AssetComponents\Pages;

use App\Filament\Resources\Core\AssetComponents\AssetComponentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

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
