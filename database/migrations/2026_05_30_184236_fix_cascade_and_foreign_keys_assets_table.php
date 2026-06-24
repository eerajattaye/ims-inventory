<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // List of tables and columns that point to core entities (Assets, Locations, etc.)
        // These MUST be restricted to prevent accidental history wipeout.
        $restrictions = [
            'alerts' => ['asset_id'],
            'asset_accessories' => ['asset_id'],
            'asset_assignments' => ['asset_id'],
            'asset_components' => ['asset_id'],
            'asset_dependencies' => ['asset_id', 'depends_on_asset_id'],
            'asset_lifecycle_events' => ['asset_id'], // Crucial for audit trails
            'asset_metrics' => ['asset_id'],
            'asset_transfers' => ['asset_id'],
            'depreciation_schedules' => ['asset_id'],
            'disposal_requests' => ['asset_id'],
            'maintenance_records' => ['asset_id'],
            'warranties' => ['asset_id'],
            'assets' => ['asset_type_id', 'category_id'],
            'asset_types' => ['category_id'],
            'inventory_stocks' => ['asset_type_id', 'warehouse_id'],
            'inventory_transactions' => ['asset_type_id', 'warehouse_id'],
            'inventory_warehouses' => ['location_id'],
            'license_allocations' => ['license_id'],
            'procurement_items' => ['asset_type_id'],
        ];

        foreach ($restrictions as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    // 1. Drop the existing foreign key
                    $table->dropForeign([$column]);

                    // 2. Recreate with RESTRICT
                    // Note: You may need to adjust the referenced table name if it differs
                    $referencedTable = match ($column) {
                        'warehouse_id' => 'inventory_warehouses',
                        'license_id' => 'software_licenses',
                        'category_id' => 'asset_categories',
                        'location_id' => 'locations',
                        'asset_type_id', 'depends_on_asset_id' => 'asset_types', // depends_on_asset_id actually points to assets, let's fix that logic below
                        default => str_replace('_id', 's', $column) // Simple pluralization guess
                    };

                    // Manual correction for specific edge cases
                    if ($column === 'depends_on_asset_id') $referencedTable = 'assets';
                    if ($column === 'asset_type_id') $referencedTable = 'asset_types';
                    if ($column === 'warehouse_id') $referencedTable = 'inventory_warehouses';
                    if ($column === 'license_id') $referencedTable = 'software_licenses';
                    if ($column === 'category_id') $referencedTable = 'asset_categories';
                    if ($column === 'location_id') $referencedTable = 'locations';
                    if ($column === 'asset_id') $referencedTable = 'assets';

                    $table->foreign($column)
                        ->references('id')
                        ->on($referencedTable)
                        ->onDelete('restrict'); // <--- THE SAFETY NET
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public
    function down(): void
    {
        // Reverting is complex as we'd need to know the exact previous state.
        // In a production scenario, you typically don't rollback foreign key safety.
    }
};
