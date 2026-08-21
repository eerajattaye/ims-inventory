<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Enums\V1\AssetStatus;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;

class AssetDeleteAction extends DeleteAction
{
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->modalHeading('Delete Asset')
            ->modalDescription('Are you sure you want to delete this asset? It will be soft‑deleted and can be restored later.')
            ->modalIcon(Icons::DELETE)
            ->before(function ($record, DeleteAction $action): void {
                if ($record->status === AssetStatus::IN_USE) {
                    Notification::make()->danger()->title('Cannot delete')
                        ->body('This asset is used in use')
                        ->send();
                    $action->cancel();
                }
                if ($record->assignments()->where('is_active', true)->exists()) {
                    Notification::make()
                        ->danger()
                        ->title('Cannot delete')
                        ->body('Asset has active assignments')
                        ->send();
                    $action->cancel();
                }
                if ($record->workOrders()->whereNotIn('status', ['draft', 'cancelled'])->exists()) {
                    Notification::make()->danger()->title('Cannot delete: Asset has in-progress work orders')->send();
                    $action->cancel();
                }
                if ($record->dependencies()->exists() || $record->dependentAssets()->exists()) {
                    Notification::make()->danger()->title('Cannot delete: Asset has dependencies')->send();
                    $action->cancel();
                }
            });
    }
}
