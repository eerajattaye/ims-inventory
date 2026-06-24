<?php

namespace App\Filament\Resources\Core\AssetTypes\Pages;

use App\Filament\Resources\Core\AssetTypes\AssetTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAssetType extends CreateRecord
{
    protected static string $resource = AssetTypeResource::class;
}
