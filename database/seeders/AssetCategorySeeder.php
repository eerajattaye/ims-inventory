<?php

namespace Database\Seeders;

use App\Models\V1\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'IT Hardware', 'code' => 'IT-HW', 'depreciation_life_years' => 3],
            ['name' => 'Networking', 'code' => 'NET', 'depreciation_life_years' => 5],
            ['name' => 'Servers', 'code' => 'SRV', 'parent_category' => 'IT-HW', 'depreciation_life_years' => 4],
            ['name' => 'Workstations', 'code' => 'WS', 'parent_category' => 'IT-HW', 'depreciation_life_years' => 3],
            ['name' => 'Software', 'code' => 'SW', 'depreciation_life_years' => 1],
            ['name' => 'Facilities', 'code' => 'FAC', 'depreciation_life_years' => 10],
            ['name' => 'Vehicles', 'code' => 'VEH', 'depreciation_life_years' => 5],
            ['name' => 'Office Equipment', 'code' => 'OFF', 'depreciation_life_years' => 5],
        ];

        foreach ($categories as $cat) {
            $parent = null;
            if (isset($cat['parent_category'])) {
                $parent = AssetCategory::where('code', $cat['parent_category'])->first();
                unset($cat['parent_category']);
            }
            AssetCategory::create(array_merge($cat, ['parent_category_id' => $parent?->id]));
        }
    }
}
