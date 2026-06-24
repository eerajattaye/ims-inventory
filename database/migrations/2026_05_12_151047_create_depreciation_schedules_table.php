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
        Schema::create('depreciation_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->string('method', 30);
            $table->decimal('purchase_cost', 15, 2);
            $table->decimal('salvage_value', 15, 2);
            $table->integer('useful_life_months');
            $table->decimal('monthly_depreciation', 15, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->json('yearly_schedule')->nullable();
            $table->decimal('accumulated_depreciation', 15, 2)->default(0);
            $table->decimal('current_book_value', 15, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depreciation_schedules');
    }
};
