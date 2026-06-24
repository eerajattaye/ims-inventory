<?php

namespace App\Services\V1;

use App\Models\AssetType;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Models\V1\Asset;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;


class AssetCreationService
{
    /**
     * Create a new individual asset and decrement stock from a specified warehouse.
     *
     * @throws Exception
     * @throws Throwable
     */
    public static function createFromStock(array $assetData, string $warehouseId): Asset
    {
        $assetTypeId = $assetData['asset_type_id'];

        // Find stock record
        $stock = InventoryStock::where('warehouse_id', $warehouseId)
            ->where('asset_type_id', $assetTypeId)
            ->first();

        if (!$stock || $stock->quantity_on_hand <= 0) {
            throw new Exception('No available stock for this asset type in the selected warehouse.');
        }

        return DB::transaction(static function () use ($assetData, $stock, $warehouseId) {
            // Create the asset
            /* @var $asset Asset */
            $asset = Asset::create($assetData);

            // Decrement inventory stock
            InventoryService::adjust($stock, 'issue', 1, [
                'reason' => 'Asset created from stock',
                'asset_id' => $asset->id,
                'performed_by' => auth()->id(),
                'reference_number' => $asset->asset_tag,
            ]);

            // Optionally update asset's location to the warehouse's location
            $warehouse = InventoryWarehouse::find($warehouseId);
            if ($warehouse && $warehouse->location_id && !$asset->location_id) {
                $asset->location_id = $warehouse->location_id;
                $asset->saveQuietly();
            }

            return $asset;
        });
    }
}
