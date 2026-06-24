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
        Schema::create('stock_takes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('type', ['full', 'cycle', 'spot'])->default('cycle');
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled'])->default('planned');
            $table->uuid('warehouse_id')->nullable(); // null for full company stock take
            $table->uuid('asset_type_id')->nullable(); // for cycle count of specific category
            $table->date('scheduled_date');
            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->uuid('assigned_to')->nullable(); // person responsible
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('warehouse_id')->references('id')->on('inventory_warehouses')->onDelete('set null');
            $table->foreign('asset_type_id')->references('id')->on('asset_types')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_takes');
    }
};
