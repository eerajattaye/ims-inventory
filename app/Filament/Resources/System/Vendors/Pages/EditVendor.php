<?php

namespace App\Filament\Resources\System\Vendors\Pages;

use App\Filament\Resources\System\Vendors\VendorResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditVendor extends EditRecord
{
    protected static string $resource = VendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function ($record, DeleteAction $action): void {
                    if ($record->assets()->exists()) {
                        Notification::make()->danger()->title('Cannot delete: Vendor has associated assets')->send();
                        $action->halt();
                    }
                    if ($record->procurementOrders()->exists()) {
                        Notification::make()->danger()->title('Cannot delete: Vendor has procurement orders')->send();
                        $action->halt();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
