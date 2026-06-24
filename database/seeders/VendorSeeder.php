<?php

namespace Database\Seeders;

use App\Models\V1\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            ['name' => 'Dell Technologies', 'code' => 'DELL', 'vendor_tier' => 'strategic', 'performance_rating' => 95],
            ['name' => 'Cisco Systems', 'code' => 'CISCO', 'vendor_tier' => 'strategic', 'performance_rating' => 98],
            ['name' => 'Microsoft', 'code' => 'MSFT', 'vendor_tier' => 'strategic', 'performance_rating' => 97],
            ['name' => 'HP Inc.', 'code' => 'HP', 'vendor_tier' => 'preferred', 'performance_rating' => 88],
            ['name' => 'Lenovo', 'code' => 'LENOVO', 'vendor_tier' => 'standard', 'performance_rating' => 82],
            ['name' => 'Schneider Electric', 'code' => 'SCHNEIDER', 'vendor_tier' => 'preferred', 'performance_rating' => 91],
            ['name' => 'Vertiv', 'code' => 'VERTIV', 'vendor_tier' => 'standard', 'performance_rating' => 85],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}
