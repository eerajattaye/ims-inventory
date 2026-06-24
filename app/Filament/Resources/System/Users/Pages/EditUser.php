<?php

namespace App\Filament\Resources\System\Users\Pages;

use App\Filament\Resources\System\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
            ->before(function ($record, DeleteAction $action): void {
                if ($record->assignedAssets()->where('is_active', true)->exists()) {
                    Notification::make()->danger()->title('Cannot delete: User has active asset assignments')->send();
                   $action->halt();
                }
            }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
