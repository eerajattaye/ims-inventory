<?php

namespace Database\Seeders;

use App\Models\V1\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Global Headquarters',
                'code' => 'HQ-001',
                'type' => 'headquarters',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'is_active' => true,
            ],
            [
                'name' => 'East Coast Data Center',
                'code' => 'DC-01',
                'type' => 'data_center',
                'parent_location_code' => 'HQ-001',
                'city' => 'Ashburn',
                'state' => 'VA',
            ],
            [
                'name' => 'West Coast Data Center',
                'code' => 'DC-02',
                'type' => 'data_center',
                'parent_location_code' => 'HQ-001',
                'city' => 'Santa Clara',
                'state' => 'CA',
            ],
            [
                'name' => 'Chicago Warehouse',
                'code' => 'WH-01',
                'type' => 'warehouse',
                'parent_location_code' => 'HQ-001',
                'city' => 'Chicago',
                'state' => 'IL',
            ],
            [
                'name' => 'EMEA Regional Office',
                'code' => 'EMEA-01',
                'type' => 'regional_office',
                'city' => 'London',
                'country' => 'GB',
            ],
        ];

        foreach ($locations as $loc) {
            $parent = null;
            if (isset($loc['parent_location_code'])) {
                $parent = Location::where('code', $loc['parent_location_code'])->first();
                unset($loc['parent_location_code']);
            }
            Location::create(array_merge($loc, ['parent_location_id' => $parent?->id]));
        }
    }
}
