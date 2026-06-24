<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;

class EditSoftwareLicense extends EditRecord
{
    protected static string $resource = SoftwareLicenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->before(function ($record, DeleteAction $action): void {
                    if ($record->allocations()->where('status', 'active')->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('Cannot delete')
                            ->body('License has active allocations')
                            ->send();
                        $action->cancel();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
