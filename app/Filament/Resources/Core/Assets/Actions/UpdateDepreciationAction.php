<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Models\V1\Asset;
use App\Services\V1\DepreciationService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Override;

class UpdateDepreciationAction extends Action
{

    #[Override]
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->label('Update Depreciation')
            ->icon(Icons::CALCULATOR)
            ->requiresConfirmation()
            ->color('gray')
            ->action(function (Asset $record): void {
                $recipient = auth()->user();
                try {
                    DepreciationService::generate($record);
                    Notification::make()
                        ->success()
                        ->title('Depreciation updated')
                        ->body("{$record->name} - Current value: {$record->current_value}")
                        ->sendToDatabase($recipient, isEventDispatched: true);
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Error')
                        ->body($e->getMessage())
                        ->danger()
                        ->sendToDatabase($recipient, isEventDispatched: true);
                }

            });
    }
}
