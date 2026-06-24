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
        Schema::table('inventory_stocks', function (Blueprint $table) {
            $table->integer('minimum_quantity')->default(0)->after('quantity_available');
            $table->integer('maximum_quantity')->nullable()->after('minimum_quantity');
            $table->timestamp('reservation_expires_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(
            'inventory_stocks', function (Blueprint $table) {
            $table->dropColumn([
                'minimum_quantity',
                'maximum_quantity',
                'reservation_expires_at'
            ]);
        }
        );
    }
};
