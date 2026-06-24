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
        Schema::create('asset_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->string('manufacturer', 150)->nullable();
            $table->string('model', 150)->nullable();
            $table->string('model_number', 100)->nullable();
            $table->string('part_number', 100)->nullable();
            $table->string('sku', 100)->nullable();
            $table->json('specifications')->nullable();
            $table->json('default_attributes')->nullable();
            $table->json('component_schema')->nullable();
            $table->json('accessory_schema')->nullable();
            $table->json('network_schema')->nullable();
            $table->decimal('default_purchase_cost', 15, 2)->nullable();
            $table->decimal('default_salvage_value', 15, 2)->nullable();
            $table->integer('default_warranty_months')->default(12);
            $table->integer('default_lifecycle_months')->default(60);
            $table->integer('default_maintenance_interval_days')->default(90);
            $table->json('power_requirements')->nullable();
            $table->json('environmental_requirements')->nullable();
            $table->string('compliance_class', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('id')->on('asset_categories')->onDelete('cascade');
            $table->index(['category_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_types');
    }
};
