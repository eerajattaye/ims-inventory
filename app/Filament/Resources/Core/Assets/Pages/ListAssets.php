<?php

namespace App\Filament\Resources\Core\Assets\Pages;

use App\Filament\Resources\Core\Assets\AssetResource;
use App\Filament\Resources\Core\Assets\Widgets\AssetStatsOverview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssets extends ListRecords
{
    protected static string $resource = AssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Asset'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AssetStatsOverview::class,
        ];
    }
}
