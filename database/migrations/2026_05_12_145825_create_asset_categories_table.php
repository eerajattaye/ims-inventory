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
        Schema::create('asset_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('parent_category_id')->nullable();
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 50)->nullable();
            $table->json('default_attributes')->nullable();
            $table->json('required_fields')->nullable();
            $table->integer('depreciation_life_years')->default(5);
            $table->string('depreciation_method', 30)->default('straight_line');
            $table->boolean('is_trackable')->default(true);
            $table->boolean('requires_maintenance')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_category_id')->references('id')->on('asset_categories')->onDelete('set null');
            $table->index(['parent_category_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_categories');
    }
};
