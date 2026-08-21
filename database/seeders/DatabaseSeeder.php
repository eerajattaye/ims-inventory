<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AssetCategorySeeder::class,
            LocationSeeder::class,
            DepartmentSeeder::class,
            VendorSeeder::class,
            UserSeeder::class,
            AssetTypeSeeder::class,
            SlaDefinitionSeeder::class,
            InventoryWarehouseSeeder::class,
            TagSeeder::class,
            AssetSeeder::class,
            AssetComponentSeeder::class,
            WorkOrderSeeder::class,
            InventoryStockSeeder::class,
            ProcurementOrderSeeder::class,
        ]);
    }
}
