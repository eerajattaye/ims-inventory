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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('warehouse_id');
            $table->uuid('asset_type_id');
            $table->enum('transaction_type', ['receive', 'issue', 'transfer', 'return', 'adjustment_add', 'adjustment_subtract', 'write_off', 'reservation', 'reservation_release']);
            $table->integer('quantity');
            $table->integer('quantity_before');
            $table->integer('quantity_after');
            $table->uuid('from_warehouse_id')->nullable();
            $table->uuid('to_warehouse_id')->nullable();
            $table->uuid('asset_id')->nullable();
            $table->uuid('work_order_id')->nullable();
            $table->uuid('procurement_order_id')->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->text('reason')->nullable();
            $table->json('transaction_data')->nullable();
            $table->uuid('performed_by')->nullable();
            $table->timestamp('transaction_at');
            $table->timestamps();

            $table->foreign('warehouse_id')->references('id')->on('inventory_warehouses')->onDelete('cascade');
            $table->foreign('asset_type_id')->references('id')->on('asset_types')->onDelete('cascade');
            $table->foreign('from_warehouse_id')->references('id')->on('inventory_warehouses')->onDelete('set null');
            $table->foreign('to_warehouse_id')->references('id')->on('inventory_warehouses')->onDelete('set null');
            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('set null');
            $table->foreign('work_order_id')->references('id')->on('work_orders')->onDelete('set null');
            $table->index(['warehouse_id', 'transaction_type']);
            $table->index('transaction_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
