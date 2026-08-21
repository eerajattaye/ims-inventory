<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents\Pages;

use App\Filament\Resources\Core\AssetLifecycleEvents\AssetLifecycleEventResource;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetLifecycleEvent extends ViewRecord
{
    protected static string $resource = AssetLifecycleEventResource::class;
}
