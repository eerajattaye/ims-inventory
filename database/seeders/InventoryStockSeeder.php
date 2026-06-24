<?php

namespace Database\Seeders;

use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Models\V1\AssetType;
use Illuminate\Database\Seeder;

class InventoryStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainWarehouse = InventoryWarehouse::where('code', 'WH-MAIN')->first();
        $dcSpares = InventoryWarehouse::where('code', 'DC-SPARE')->first();
        $serverType = AssetType::where('code', 'RACK-SRV')->first();
        $desktopType = AssetType::where('code', 'DESKTOP')->first();
        $switchType = AssetType::where('code', 'SWITCH')->first();

        $stocks = [
            ['warehouse_code' => 'WH-MAIN', 'asset_type_code' => 'RACK-SRV', 'quantity_on_hand' => 5, 'reorder_point' => 2, 'reorder_quantity' => 3, 'unit_cost' => 12000],
            ['warehouse_code' => 'WH-MAIN', 'asset_type_code' => 'DESKTOP', 'quantity_on_hand' => 20, 'reorder_point' => 5, 'reorder_quantity' => 10, 'unit_cost' => 1500],
            ['warehouse_code' => 'DC-SPARE', 'asset_type_code' => 'RACK-SRV', 'quantity_on_hand' => 2, 'reorder_point' => 1, 'reorder_quantity' => 2, 'unit_cost' => 12000],
            ['warehouse_code' => 'DC-SPARE', 'asset_type_code' => 'SWITCH', 'quantity_on_hand' => 3, 'reorder_point' => 1, 'reorder_quantity' => 2, 'unit_cost' => 4500],
        ];

        foreach ($stocks as $stock) {
            $warehouse = InventoryWarehouse::where('code', $stock['warehouse_code'])->first();
            $assetType = AssetType::where('code', $stock['asset_type_code'])->first();
            unset($stock['warehouse_code'], $stock['asset_type_code']);

            InventoryStock::create(array_merge($stock, [
                'warehouse_id' => $warehouse->id,
                'asset_type_id' => $assetType->id,
                'quantity_available' => $stock['quantity_on_hand'],
                'quantity_reserved' => 0,
            ]));
        }
    }
}
