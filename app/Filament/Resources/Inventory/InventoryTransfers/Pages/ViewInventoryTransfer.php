<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Inventory\InventoryTransfers\InventoryTransferResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryTransfer extends ViewRecord
{
    protected static string $resource = InventoryTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn ($record): bool => $record->isPending()),
            Action::make('back')
                ->url(fn () => InventoryTransferResource::getUrl('index'))
                ->icon(Icons::BACK),
        ];
    }
}
