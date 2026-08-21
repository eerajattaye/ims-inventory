<?php

namespace Database\Seeders;

use App\Models\V1\Asset;
use App\Models\V1\AssetComponent;
use App\Models\V1\AssetType;
use Illuminate\Database\Seeder;

class AssetComponentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serverAsset = Asset::where('asset_tag', 'SRV-001')->first();
        $switchAsset = Asset::where('asset_tag', 'SW-001')->first();
        $workstationAsset = Asset::where('asset_tag', 'WS-101')->first();
        $firewallAsset = Asset::where('asset_tag', 'FW-001')->first();

        if (! $serverAsset || ! $switchAsset || ! $workstationAsset || ! $firewallAsset) {
            return;
        }

        $serverType = AssetType::where('code', 'RACK-SRV')->first();
        $desktopType = AssetType::where('code', 'DESKTOP')->first();
        $switchType = AssetType::where('code', 'SWITCH')->first();
        $firewallType = AssetType::where('code', 'FW')->first();

        $primaryPsu = AssetComponent::create([
            'asset_id' => $serverAsset->id,
            'component_type_id' => $serverType?->id,
            'name' => 'Power Supply 1',
            'manufacturer' => 'Dell',
            'model' => 'H750P-01',
            'serial_number' => 'PSU-SRV001-01',
            'part_number' => 'H750P',
            'specifications' => [
                'wattage' => 750,
                'efficiency' => '94%',
                'input_voltage' => '100-240V',
            ],
            'status' => 'operational',
            'install_date' => '2024-02-05',
            'warranty_end_date' => '2027-02-05',
            'metadata' => [
                'installed_by' => 'Tech Team A',
                'rack' => 'R1',
            ],
        ]);

        AssetComponent::create([
            'asset_id' => $serverAsset->id,
            'component_type_id' => $serverType?->id,
            'name' => 'Power Supply 2',
            'manufacturer' => 'Dell',
            'model' => 'H750P-02',
            'serial_number' => 'PSU-SRV001-02',
            'part_number' => 'H750P',
            'specifications' => [
                'wattage' => 750,
                'efficiency' => '94%',
                'input_voltage' => '100-240V',
            ],
            'status' => 'operational',
            'install_date' => '2024-02-05',
            'warranty_end_date' => '2027-02-05',
            'metadata' => [
                'installed_by' => 'Tech Team A',
                'rack' => 'R1',
            ],
        ]);

        AssetComponent::create([
            'asset_id' => $serverAsset->id,
            'component_type_id' => $serverType?->id,
            'name' => 'RAID Controller',
            'manufacturer' => 'Broadcom',
            'model' => 'MegaRAID 9560-16i',
            'serial_number' => 'RAID-SRV001-01',
            'part_number' => '9560-16i',
            'specifications' => [
                'interface' => 'PCIe 4.0 x8',
                'cache' => '4GB',
                'supported_drives' => 16,
            ],
            'status' => 'degraded',
            'install_date' => '2024-02-07',
            'warranty_end_date' => '2027-02-07',
            'metadata' => [
                'notes' => 'One drive is rebuilding',
            ],
        ]);

        AssetComponent::create([
            'asset_id' => $switchAsset->id,
            'component_type_id' => $switchType?->id,
            'name' => 'Network Line Card 1',
            'manufacturer' => 'Cisco',
            'model' => 'C9300-48U',
            'serial_number' => 'NC-SW001-01',
            'part_number' => 'C9300-48U',
            'specifications' => [
                'ports' => 48,
                'port_speed' => '1Gbps',
                'interface' => 'SFP+',
            ],
            'status' => 'operational',
            'install_date' => '2023-11-10',
            'warranty_end_date' => '2026-11-10',
            'metadata' => [
                'slot' => 'A1',
            ],
        ]);

        AssetComponent::create([
            'asset_id' => $workstationAsset->id,
            'component_type_id' => $desktopType?->id,
            'name' => 'Memory Module',
            'manufacturer' => 'Kingston',
            'model' => 'FURY Beast DDR5',
            'serial_number' => 'MEM-WS101-01',
            'part_number' => 'KF552C40BB-32',
            'specifications' => [
                'capacity' => 32,
                'capacity_unit' => 'GB',
                'speed' => '5200MT/s',
                'type' => 'DDR5',
            ],
            'status' => 'operational',
            'install_date' => '2024-03-25',
            'warranty_end_date' => '2027-03-25',
            'metadata' => [
                'slot' => 'DIMM A1',
            ],
        ]);

        AssetComponent::create([
            'asset_id' => $firewallAsset->id,
            'component_type_id' => $firewallType?->id,
            'name' => 'SD-WAN Module',
            'manufacturer' => 'Palo Alto',
            'model' => 'PA-440-SDW',
            'serial_number' => 'SDW-FW001-01',
            'part_number' => 'PA-440-SDW',
            'specifications' => [
                'throughput' => '2Gbps',
                'supported_sessions' => 500000,
            ],
            'status' => 'operational',
            'install_date' => '2024-04-12',
            'warranty_end_date' => '2027-04-12',
            'metadata' => [
                'license' => 'Active',
            ],
        ]);
    }
}
