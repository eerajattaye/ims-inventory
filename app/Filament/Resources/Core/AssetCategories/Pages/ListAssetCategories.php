<?php

namespace App\Filament\Resources\Core\AssetCategories\Pages;

use App\Filament\Resources\Core\AssetCategories\AssetCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssetCategories extends ListRecords
{
    protected static string $resource = AssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Asset Category'),
        ];
    }
}
