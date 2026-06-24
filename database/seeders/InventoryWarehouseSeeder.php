<?php

namespace Database\Seeders;

use App\Models\V1\InventoryWarehouse;
use App\Models\V1\Location;
use Illuminate\Database\Seeder;

class InventoryWarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $chicago = Location::where('code', 'WH-01')->first();
        $ashburn = Location::where('code', 'DC-01')->first();

        $warehouses = [
            ['location_code' => 'WH-01', 'name' => 'Main Warehouse', 'code' => 'WH-MAIN', 'type' => 'main'],
            ['location_code' => 'DC-01', 'name' => 'Data Center Spares', 'code' => 'DC-SPARE', 'type' => 'satellite'],
            ['location_code' => 'DC-01', 'name' => 'Quarantine Zone', 'code' => 'QUAR-01', 'type' => 'quarantine'],
            ['location_code' => 'WH-01', 'name' => 'Repair Depot', 'code' => 'REPAIR-01', 'type' => 'repair'],
        ];

        foreach ($warehouses as $wh) {
            $loc = Location::where('code', $wh['location_code'])->first();
            unset($wh['location_code']);
            InventoryWarehouse::create(array_merge($wh, ['location_id' => $loc->id]));
        }
    }
}
