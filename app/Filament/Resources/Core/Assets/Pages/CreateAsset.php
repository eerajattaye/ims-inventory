<?php

namespace App\Filament\Resources\Core\Assets\Pages;

use App\Filament\Resources\Core\Assets\AssetResource;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Services\V1\InventoryService;
use Exception;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAsset extends CreateRecord
{
    protected static string $resource = AssetResource::class;

    protected ?string $sourceWarehouseId = null;

    protected function getFormSchema(): array
    {
        return array_merge(parent::getFormSchema(), [
            Select::make('source_warehouse_id')
                ->label('Source Warehouse (if taking from stock)')
                ->options(InventoryWarehouse::where('is_active', true)->pluck('name', 'id'))
                ->nullable()
                ->helperText('Select a warehouse to decrement stock when this asset is created.'),
        ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store the warehouse ID temporarily and remove it from asset data
        $this->sourceWarehouseId = $data['source_warehouse_id'] ?? null;
        unset($data['source_warehouse_id']);

        return $data;
    }

    /**
     * @throws Exception
     */
    protected function afterCreate(): void
    {
        if (! $this->sourceWarehouseId) {
            return;
        }

        $asset = $this->record;
        $warehouseId = $this->sourceWarehouseId;

        // Find the stock record for this asset type in the selected warehouse
        $stock = InventoryStock::where('warehouse_id', $warehouseId)
            ->where('asset_type_id', $asset->asset_type_id)
            ->first();

        if (! $stock || $stock->quantity_on_hand <= 0) {
            Notification::make()
                ->danger()
                ->title('Stock Decrement Failed')
                ->body('No available stock for this asset type in the selected warehouse.')
                ->send()
                ->persistent();

            \Log::error('Asset created without stock decrement', [
                'asset_id' => $asset->id,
                'asset_tag' => $asset->asset_tag,
                'warehouse_id' => $warehouseId,
            ]);

            return;
        }

        // Decrement stock by 1 (issue)
        InventoryService::adjust(
            stock: $stock,
            type: 'issue',
            quantity: 1,
            meta: [
                'reason' => 'Asset created from stock',
                'asset_id' => $asset->id,
                'performed_by' => auth()->id(),
                'reference_number' => $asset->asset_tag,
            ]
        );

        //        // Optionally set the asset's location to the warehouse's location
        $warehouse = InventoryWarehouse::find($warehouseId);
        if ($warehouse && $warehouse->location_id && ! $asset->location_id) {
            $asset->location_id = $warehouse->location_id;
            $asset->saveQuietly();
        }

        Notification::make()
            ->success()
            ->title('Stock Decremented')
            ->body("Stock for {$asset->assetType->name} reduced by 1 in warehouse {$warehouse->name}.")
            ->send();
    }
}
