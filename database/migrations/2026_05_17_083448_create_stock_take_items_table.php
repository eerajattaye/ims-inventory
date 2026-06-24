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
        Schema::create('stock_take_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('stock_take_id');
            $table->uuid('inventory_stock_id')->nullable(); // link to existing stock record
            $table->uuid('asset_type_id');
            $table->uuid('warehouse_id');
            $table->integer('expected_quantity');
            $table->integer('counted_quantity')->nullable();
            $table->integer('variance')->nullable();
            $table->enum('status', ['pending', 'counted', 'approved', 'adjusted'])->default('pending');
            $table->text('notes')->nullable();
            $table->uuid('counted_by')->nullable();
            $table->timestamp('counted_at')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('stock_take_id')->references('id')->on('stock_takes')->onDelete('cascade');
            $table->foreign('inventory_stock_id')->references('id')->on('inventory_stocks')->onDelete('set null');
            $table->foreign('asset_type_id')->references('id')->on('asset_types');
            $table->foreign('warehouse_id')->references('id')->on('inventory_warehouses');
            $table->foreign('counted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            $table->unique(['stock_take_id', 'asset_type_id', 'warehouse_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_take_items');
    }
};
