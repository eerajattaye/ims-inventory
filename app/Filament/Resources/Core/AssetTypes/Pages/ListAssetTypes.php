<?php

namespace App\Filament\Resources\Core\AssetTypes\Pages;

use App\Filament\Resources\Core\AssetTypes\AssetTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssetTypes extends ListRecords
{
    protected static string $resource = AssetTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Asset Type'),
        ];
    }
}
