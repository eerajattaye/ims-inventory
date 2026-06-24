<?php

namespace App\Filament\Resources\Inventory\InventoryTransfers\Pages;

use App\Filament\Resources\Inventory\InventoryTransfers\InventoryTransferResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditInventoryTransfer extends EditRecord
{
    protected static string $resource = InventoryTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->visible(fn ($record): bool =>
                    $record->isPending() || $record->isRejected()
                ),
        ];
    }
}
