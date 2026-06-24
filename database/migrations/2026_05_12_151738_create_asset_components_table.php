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
        Schema::create('asset_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->uuid('component_type_id')->nullable();
            $table->string('name', 255);
            $table->string('component_type', 50);
            $table->string('manufacturer', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->string('part_number', 100)->nullable();
            $table->json('specifications')->nullable();
            $table->enum('status', ['operational', 'degraded', 'failed', 'replaced', 'removed'])->default('operational');
            $table->decimal('capacity', 15, 2)->nullable();
            $table->string('capacity_unit', 20)->nullable();
            $table->date('install_date')->nullable();
            $table->date('warranty_end_date')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_hot_swappable')->default(false);
            $table->boolean('is_redundant')->default(false);
            $table->uuid('redundant_component_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('component_type_id')->references('id')->on('asset_types')->onDelete('set null');
            $table->foreign('redundant_component_id')->references('id')->on('asset_components')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_components');
    }
};
