<?php

namespace App\Filament\Resources\Core\AssetCategories\Pages;

use App\Filament\Resources\Core\AssetCategories\AssetCategoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetCategory extends ViewRecord
{
    protected static string $resource = AssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
