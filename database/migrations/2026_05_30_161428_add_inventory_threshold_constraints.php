<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_min_qty
            CHECK (minimum_quantity >= 0)
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_max_qty
            CHECK (
                maximum_quantity IS NULL
                OR maximum_quantity >= minimum_quantity
            )
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_reorder_point
            CHECK (
                reorder_point >= 0
            )
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_reorder_qty
            CHECK (
                reorder_quantity >= 0
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CHECK chk_min_qty
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CHECK chk_max_qty
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CHECK chk_reorder_point
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CHECK chk_reorder_qty
        ");
    }
};
