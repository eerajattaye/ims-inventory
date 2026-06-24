<?php

namespace App\Filament\Resources\Core\AssetTransfers\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Core\AssetTransfers\AssetTransferResource;

class ViewAssetTransfer extends ViewRecord
{
    protected static string $resource = AssetTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(fn() => $this->record->isPending()),
        ];
    }
}
