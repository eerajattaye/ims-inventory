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
        /*
       |--------------------------------------------------------------------------
       | Cleanup Existing Bad Data
       |--------------------------------------------------------------------------
       */

        DB::statement("
            UPDATE procurement_orders
            SET subtotal = 0
            WHERE subtotal < 0
        ");

        DB::statement("
            UPDATE procurement_orders
            SET tax_amount = 0
            WHERE tax_amount < 0
        ");

        DB::statement("
            UPDATE procurement_orders
            SET shipping_cost = 0
            WHERE shipping_cost < 0
        ");

        DB::statement("
            UPDATE procurement_orders
            SET total_cost = 0
            WHERE total_cost < 0
        ");

        /*
        |--------------------------------------------------------------------------
        | Add Constraints
        |--------------------------------------------------------------------------
        */

        DB::statement("
            ALTER TABLE procurement_orders
            ADD CONSTRAINT chk_po_subtotal
            CHECK (subtotal >= 0)
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            ADD CONSTRAINT chk_po_tax
            CHECK (tax_amount >= 0)
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            ADD CONSTRAINT chk_po_shipping
            CHECK (shipping_cost >= 0)
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            ADD CONSTRAINT chk_po_total
            CHECK (total_cost >= 0)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE procurement_orders
            DROP CHECK chk_po_subtotal
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            DROP CHECK chk_po_tax
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            DROP CHECK chk_po_shipping
        ");

        DB::statement("
            ALTER TABLE procurement_orders
            DROP CHECK chk_po_total
        ");
    }
};
