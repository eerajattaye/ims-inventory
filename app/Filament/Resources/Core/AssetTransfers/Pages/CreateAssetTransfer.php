<?php

namespace App\Filament\Resources\Core\AssetTransfers\Pages;

use App\Filament\Resources\Core\AssetTransfers\AssetTransferResource;
use App\Services\V1\AssetTransferService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Mockery\Exception;
use Throwable;

class CreateAssetTransfer extends CreateRecord
{
    protected static string $resource = AssetTransferResource::class;

    /**
     * @throws Throwable
     */
    protected function afterCreate(): void
    {
        /* @var AssetTransfer $transfer */
        $transfer = $this->record;
        /* @var Asset $asset */
        $asset = $this->record->asset;
        /* @var Location $location */
        $toLocation = $this->record->toLocation;
        try {
            //            $data = new AssetTransferRequestDTO(
            //                asset: $asset,
            //                toLocation: $toLocation,
            //                reason: $this->record->reason,
            //                transferMethod: $this->record->transferMethod,
            //                trackingNumber: $this->record->trackingNumber,
            //                notes: $this->record->notes
            //            );
            //            AssetTransferService::requestTransfer($data);
            AssetTransferService::initializeTransfer($transfer);
        } catch (Exception $e) {
            Notification::make()
                ->danger()
                ->title('Failed to create asset transfer')
                ->body($e->getMessage())
                ->send();
            $this->record->delete();
            $this->halt();
        }
    }
}
