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
        Schema::table('asset_components', function (Blueprint $table) {
            $table->dropForeign(['redundant_component_id']);

            $table->dropColumn([
                'component_type',
                'is_hot_swappable',
                'is_redundant',
                'redundant_component_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_components', function (Blueprint $table) {
            //
        });
    }
};
