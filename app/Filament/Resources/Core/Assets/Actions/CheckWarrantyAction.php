<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Models\V1\Asset;
use App\Services\V1\WarrantyService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Override;

class CheckWarrantyAction extends Action
{
    #[Override]
    public static function make(?string $name = null): static
    {
        return parent::make($name)->label('Check Warranty')
            ->icon(Icons::SHIELDCHECK)
            ->color('gray')
            ->action(function (Asset $record): void {
                $isActive = WarrantyService::checkAndUpdate($record);
                Notification::make()
                    ->success()
                    ->title('Warranty Check')
                    ->body($isActive ? 'Warranty is active' : 'No active warranty')
                    ->send();
            });
    }
}
