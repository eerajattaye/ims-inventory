<?php

namespace App\Filament\Resources\Core\Assets\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Actions\AssetDeleteAction;
use App\Filament\Resources\Core\Assets\AssetResource;
use BackedEnum;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAsset extends EditRecord
{
    protected static string $resource = AssetResource::class;
    protected static string|BackedEnum|null $navigationIcon = Icons::EDIT;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            AssetDeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

}
