<?php

namespace App\Filament\Resources\Core\AssetComponents\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Core\AssetComponents\AssetComponentResource;

class ListAssetComponents extends ListRecords
{
    protected static string $resource = AssetComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Component'),
        ];
    }
}
