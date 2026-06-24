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
        Schema::create('racks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('location_id');
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->string('row', 20)->nullable();
            $table->integer('total_units')->default(42);
            $table->integer('used_units')->default(0);
            $table->decimal('max_power_kw', 8, 2)->nullable();
            $table->decimal('current_power_kw', 8, 2)->nullable();
            $table->decimal('max_weight_kg', 8, 2)->nullable();
            $table->decimal('current_weight_kg', 8, 2)->nullable();
            $table->json('unit_map')->nullable();
            $table->enum('rack_type', ['open', 'enclosed', 'wall_mount'])->default('enclosed');
            $table->json('cooling_info')->nullable();
            $table->json('network_patch_panel')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};
