<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Core\AssetLifecycleEvents\AssetLifecycleEventResource;

class ListAssetLifecycleEvents extends ListRecords
{
    protected static string $resource = AssetLifecycleEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
