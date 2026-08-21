<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents\Pages;

use App\Filament\Resources\Core\AssetLifecycleEvents\AssetLifecycleEventResource;
use Filament\Resources\Pages\ListRecords;

class ListAssetLifecycleEvents extends ListRecords
{
    protected static string $resource = AssetLifecycleEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
