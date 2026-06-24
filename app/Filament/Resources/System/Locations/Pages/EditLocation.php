<?php

namespace App\Filament\Resources\System\Locations\Pages;

use App\Filament\Resources\System\Locations\LocationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditLocation extends EditRecord
{
    protected static string $resource = LocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
            ->before(function ($record, DeleteAction $action): void {
                if ($record->children()->exists()) {
                    Notification::make()->danger()->title('Cannot delete: Has child locations')->send();
                    $action->halt();
                }
                if ($record->assets()->exists()) {
                    Notification::make()->danger()->title('Cannot delete: Has assets')->send();
                    $action->halt();
                }
                if ($record->racks()->exists()) {
                    Notification::make()->danger()->title('Cannot delete: Has racks')->send();
                    $action->halt();
                }
            }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
