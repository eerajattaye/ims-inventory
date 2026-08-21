<?php

namespace App\Filament\Resources\Core\AssetTransfers\Pages;

use App\Filament\Resources\Core\AssetTransfers\AssetTransferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssetTransfers extends ListRecords
{
    protected static string $resource = AssetTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
