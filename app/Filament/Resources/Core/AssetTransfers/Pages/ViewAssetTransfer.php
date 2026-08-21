<?php

namespace App\Filament\Resources\Core\AssetTransfers\Pages;

use App\Filament\Resources\Core\AssetTransfers\AssetTransferResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetTransfer extends ViewRecord
{
    protected static string $resource = AssetTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(fn () => $this->record->isPending()),
        ];
    }
}
