<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Enums\V1\AssetStatus;
use App\Models\V1\Asset;
use App\Services\V1\AssetLifecycleService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Override;

class ChangeStatusAction extends Action
{
    #[Override]
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->label('Change Status')
            ->modalWidth('lg')
            ->icon(Icons::REFRESH)
            ->color('gray')
            ->schema([
                Select::make('status')
                    ->options(AssetStatus::class)
                    ->required(),
                Textarea::make('reason'),
            ])
            ->action(function (Asset $record, array $data): void {
                try {
                    $oldStatus = $record->status->getLabel();
                    AssetLifecycleService::changeStatus(
                        asset: $record,
                        newStatus: $data['status'],
                        description: $data['reason'] ?? null
                    );
                    Notification::make()
                        ->success()
                        ->title('Status updated')
                        ->body("Asset status changed from {$oldStatus} to {$data['status']->getLabeL()}")
                        ->send();
                } catch (\Exception $e) {
                    Log::error('Asset Change Status: ', ['Error Message:' => $e->getMessage()]);
                    Notification::make()
                        ->danger()
                        ->title('Status update failed')
                        ->body($e->getMessage())
                        ->send()
                        ->persistent();
                }
            })->visible(fn ($record): bool => ! $record->assignments()->where('is_active', true)->exists());
    }
}
