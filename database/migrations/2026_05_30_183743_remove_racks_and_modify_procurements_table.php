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
        // 1. Drop Racks table and related foreign keys
        Schema::dropIfExists('racks');

        // 2. Remove 'lease' and 'rental' from procurement_orders.type
        // This safely modifies the ENUM without needing doctrine/dbal
        DB::statement("ALTER TABLE `procurement_orders` MODIFY `type` ENUM('purchase') NOT NULL");

        // Optional: If EVERYTHING is a purchase now, you might not even need the 'type' column.
        // If you want to drop it entirely, uncomment the lines below:
        // Schema::table('procurement_orders', function (Blueprint $table) {
        //     $table->dropColumn('type');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate racks table (simplified for rollback)
        Schema::create('racks', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('location_id', 36);
            $table->string('name');
            $table->string('code', 50)->unique();
            // ... add other columns if rollback is needed
            $table->timestamps();
            $table->softDeletes();
        });

        // Revert ENUM
        DB::statement("ALTER TABLE `procurement_orders` MODIFY `type` ENUM('purchase','lease','rental') NOT NULL");
    }
};
