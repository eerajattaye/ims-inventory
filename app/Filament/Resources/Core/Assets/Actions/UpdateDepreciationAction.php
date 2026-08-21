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
            ->label('Rebuild Depreciation Schedule')
            ->icon(Icons::CALCULATOR)
            ->requiresConfirmation()
            ->modalHeading('Rebuild depreciation schedule?')
            ->modalDescription('Use this only after correcting the asset financial details. The current book value will be recalculated as of today; it will not post an extra monthly charge.')
            ->color('gray')
            ->authorize(fn (): bool => auth()->user()?->isAdmin() || auth()->user()?->isManager())
            ->visible(fn (Asset $record): bool => filled($record->depreciation_method) && $record->purchase_cost !== null)
            ->action(function (Asset $record): void {
                $recipient = auth()->user();
                try {
                    $schedule = DepreciationService::generate($record);
                    Notification::make()
                        ->success()
                        ->title('Depreciation schedule rebuilt')
                        ->body("{$record->name} — Current book value: {$schedule->current_book_value}")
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
