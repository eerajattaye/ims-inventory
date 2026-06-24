<?php

namespace App\Filament\Resources\Core\AssetTypes\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetTypes\AssetTypeResource;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAssetType extends EditRecord
{
    protected static string $resource = AssetTypeResource::class;
    protected static string|BackedEnum|null $navigationIcon = Icons::EDIT;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function ($record, DeleteAction $action): void {
                    // Check for dependent assets
                    if ($record->assets()->exists()) {
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('Cannot delete')
                            ->body('There are assets associated with this asset type. Please reassign or delete them first.')
                            ->send();
                        $action->cancel();
                    }
                    // Check for inventory stock records
                    if ($record->inventoryStocks()->exists()) {
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('Cannot delete')
                            ->body('This asset type has inventory stock records. Remove stock first.')
                            ->send();
                        $action->cancel();
                    }
                    // Check for procurement items
                    if ($record->procurementItems()->exists()) {
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('Cannot delete')
                            ->body('This asset type is used in procurement orders.')
                            ->send();
                        $action->cancel();
                    }
                    // Check for asset components
                    if ($record->assetComponents()->exists()) {
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('Cannot delete')
                            ->body('This asset type is used as a component in assets.')
                            ->send();
                        $action->cancel();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
