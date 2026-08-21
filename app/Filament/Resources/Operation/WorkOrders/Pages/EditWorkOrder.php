<?php

namespace App\Filament\Resources\Operation\WorkOrders\Pages;

use App\Filament\Resources\Operation\WorkOrders\WorkOrderResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditWorkOrder extends EditRecord
{
    protected static string $resource = WorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->before(function ($record, DeleteAction $action): void {
                    if (! in_array($record->status, ['draft', 'cancelled'])) {
                        Notification::make()->danger()
                            ->title('Cannot delete')
                            ->body('Only draft or cancelled work orders can be deleted')
                            ->send();
                        $action->cancel();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
