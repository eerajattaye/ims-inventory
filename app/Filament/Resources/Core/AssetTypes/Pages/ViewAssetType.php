<?php

namespace App\Filament\Resources\Core\AssetTypes\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetTypes\AssetTypeResource;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetType extends ViewRecord
{
    protected static string $resource = AssetTypeResource::class;

    protected static string|BackedEnum|null $navigationIcon = Icons::VIEW;

    protected function getHeaderActions(): array
    {
        return [
            //            EditAction::make(),
        ];
    }
}
