<?php

namespace Database\Seeders;

use App\Models\V1\AssetCategory;
use App\Models\V1\AssetType;
use Illuminate\Database\Seeder;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serverCat = AssetCategory::where('code', 'SRV')->first();
        $workstationCat = AssetCategory::where('code', 'WS')->first();
        $networkCat = AssetCategory::where('code', 'NET')->first();
        $softwareCat = AssetCategory::where('code', 'SW')->first();

        $assetTypes = [
            [
                'category_code' => 'SRV',
                'name' => 'Rack Server',
                'code' => 'RACK-SRV',
                'manufacturer' => 'Dell',
                'model' => 'PowerEdge R760',
                'default_purchase_cost' => 12000,
                'default_salvage_value' => 1000,
                'default_warranty_months' => 36,
                'default_lifecycle_months' => 60,
                'default_maintenance_interval_days' => 90,
            ],
            [
                'category_code' => 'SRV',
                'name' => 'Blade Server',
                'code' => 'BLADE-SRV',
                'manufacturer' => 'HP',
                'model' => 'Synergy 480',
                'default_purchase_cost' => 15000,
                'default_salvage_value' => 1200,
            ],
            [
                'category_code' => 'WS',
                'name' => 'Desktop Computer',
                'code' => 'DESKTOP',
                'manufacturer' => 'Lenovo',
                'model' => 'ThinkCentre M90',
                'default_purchase_cost' => 1500,
                'default_salvage_value' => 100,
            ],
            [
                'category_code' => 'NET',
                'name' => 'Network Switch',
                'code' => 'SWITCH',
                'manufacturer' => 'Cisco',
                'model' => 'Catalyst 9300',
                'default_purchase_cost' => 4500,
                'default_salvage_value' => 300,
            ],
            [
                'category_code' => 'NET',
                'name' => 'Firewall',
                'code' => 'FW',
                'manufacturer' => 'Palo Alto',
                'model' => 'PA-440',
                'default_purchase_cost' => 3500,
            ],
            [
                'category_code' => 'SW',
                'name' => 'Operating System',
                'code' => 'OS',
                'manufacturer' => 'Microsoft',
                'model' => 'Windows Server 2022',
                'default_purchase_cost' => 1200,
            ],
        ];

        foreach ($assetTypes as $type) {
            $cat = AssetCategory::where('code', $type['category_code'])->first();
            unset($type['category_code']);
            AssetType::create(array_merge($type, ['category_id' => $cat->id]));
        }
    }
}
