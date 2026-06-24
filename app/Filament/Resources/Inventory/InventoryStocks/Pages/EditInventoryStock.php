<?php

namespace App\Filament\Resources\Inventory\InventoryStocks\Pages;

use App\Filament\Resources\Inventory\InventoryStocks\InventoryStockResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditInventoryStock extends EditRecord
{
    protected static string $resource = InventoryStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->action(function ($record, DeleteAction $action): void {
                    if ($record->transactions()->exists()) {
                        Notification::make()->danger()
                            ->title('Cannot delete')
                            ->body('Stock has transaction history')
                            ->send();
                        $action->cancel();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
