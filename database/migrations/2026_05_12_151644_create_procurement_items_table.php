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
        Schema::create('procurement_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('procurement_order_id');
            $table->uuid('asset_type_id');
            $table->integer('quantity_ordered');
            $table->integer('quantity_received')->default(0);
            $table->decimal('unit_cost', 15, 2);
            $table->decimal('total_cost', 15, 2);
            $table->json('specifications')->nullable();
            $table->uuid('requested_for_department_id')->nullable();
            $table->uuid('requested_for_location_id')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'partially_received', 'received', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->foreign('procurement_order_id')->references('id')->on('procurement_orders')->onDelete('cascade');
            $table->foreign('asset_type_id')->references('id')->on('asset_types')->onDelete('cascade');
            $table->foreign('requested_for_department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('requested_for_location_id')->references('id')->on('locations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_items');
    }
};
