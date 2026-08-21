<?php

namespace App\Filament\Resources\Core\AssetAccessories\Pages;

use App\Filament\Resources\Core\AssetAccessories\AssetAccessoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssetAccessories extends ListRecords
{
    protected static string $resource = AssetAccessoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Accessory'),
        ];
    }
}
