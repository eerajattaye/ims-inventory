<?php

namespace Database\Seeders;

use App\Models\V1\Asset;
use App\Models\V1\AssetType;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\Vendor;
use App\Services\V1\DepreciationService;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serverType = AssetType::where('code', 'RACK-SRV')->first();
        $desktopType = AssetType::where('code', 'DESKTOP')->first();
        $switchType = AssetType::where('code', 'SWITCH')->first();
        $firewallType = AssetType::where('code', 'FW')->first();

        $ashburn = Location::where('code', 'DC-01')->first();
        $chicago = Location::where('code', 'WH-01')->first();
        $vendorDell = Vendor::where('code', 'DELL')->first();
        $vendorCisco = Vendor::where('code', 'CISCO')->first();
        $itDept = Department::where('code', 'IT')->first();

        $assets = [
            [
                'asset_type_code' => 'RACK-SRV',
                'asset_tag' => 'SRV-001',
                'name' => 'Database Server 1',
                'serial_number' => 'DELL-ABC123',
                'status' => 'in_use',
                'lifecycle_phase' => 'operation',
                'criticality' => 'critical',
                'location_code' => 'DC-01',
                'vendor_code' => 'DELL',
                'department_code' => 'IT',
                'purchase_cost' => 12500,
                'purchase_date' => '2024-01-15',
                'deployment_date' => '2024-02-01',
                'useful_life_months' => 60,
                'salvage_value' => 1000,
                'depreciation_method' => 'straight_line',
            ],
            [
                'asset_type_code' => 'RACK-SRV',
                'asset_tag' => 'SRV-002',
                'name' => 'App Server 1',
                'serial_number' => 'DELL-DEF456',
                'status' => 'in_use',
                'criticality' => 'high',
                'location_code' => 'DC-01',
                'vendor_code' => 'DELL',
                'purchase_cost' => 11000,
                'purchase_date' => '2024-02-10',
            ],
            [
                'asset_type_code' => 'SWITCH',
                'asset_tag' => 'SW-001',
                'name' => 'Core Switch',
                'serial_number' => 'CISCO-SW001',
                'status' => 'in_use',
                'criticality' => 'critical',
                'location_code' => 'DC-01',
                'vendor_code' => 'CISCO',
                'purchase_cost' => 5000,
                'purchase_date' => '2023-11-01',
            ],
            [
                'asset_type_code' => 'DESKTOP',
                'asset_tag' => 'WS-101',
                'name' => 'IT Workstation',
                'serial_number' => 'LENOVO-WS101',
                'status' => 'in_use',
                'criticality' => 'medium',
                'location_code' => 'HQ-001',
                'vendor_code' => 'LENOVO',
                'purchase_cost' => 1600,
                'purchase_date' => '2024-03-20',
            ],
            [
                'asset_type_code' => 'FW',
                'asset_tag' => 'FW-001',
                'name' => 'Perimeter Firewall',
                'serial_number' => 'PA-FW001',
                'status' => 'in_storage',
                'criticality' => 'critical',
                'location_code' => 'WH-01',
                'vendor_code' => 'SCHNEIDER',
                'purchase_cost' => 3800,
                'purchase_date' => '2024-04-05',
            ],
        ];

        foreach ($assets as $asset) {
            $assetType = AssetType::where('code', $asset['asset_type_code'])->first();
            $location = isset($asset['location_code']) ? Location::where('code', $asset['location_code'])->first() : null;
            $vendor = isset($asset['vendor_code']) ? Vendor::where('code', $asset['vendor_code'])->first() : null;
            $department = isset($asset['department_code']) ? Department::where('code', $asset['department_code'])->first() : null;

            unset($asset['asset_type_code'], $asset['location_code'], $asset['vendor_code'], $asset['department_code']);

            $createdAsset = Asset::create(array_merge($asset, [
                'asset_type_id' => $assetType->id,
                'category_id' => $assetType->category_id,
                'location_id' => $location?->id,
                'vendor_id' => $vendor?->id,
                'assigned_to_department_id' => $department?->id,
            ]));

            // Generate depreciation schedule
            if ($createdAsset->purchase_cost && $createdAsset->useful_life_months) {
                DepreciationService::generate($createdAsset);
            }
        }
    }
}
