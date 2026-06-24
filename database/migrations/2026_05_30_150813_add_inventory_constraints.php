<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_inventory_quantity
            CHECK (quantity_on_hand >= 0)
        ");

        \Illuminate\Support\Facades\DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_reserved_quantity
            CHECK (
                quantity_reserved >= 0
                AND quantity_reserved <= quantity_on_hand
            )
        ");

        \Illuminate\Support\Facades\DB::statement("
            ALTER TABLE inventory_stocks
            ADD CONSTRAINT chk_available_quantity
            CHECK (quantity_available >= 0)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CONSTRAINT chk_inventory_quantity
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CONSTRAINT chk_reserved_quantity
        ");

        DB::statement("
            ALTER TABLE inventory_stocks
            DROP CONSTRAINT chk_available_quantity
        ");
    }
};
