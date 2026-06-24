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
        Schema::create('asset_lifecycle_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->string('event_type', 50);
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();
            $table->string('from_phase', 30)->nullable();
            $table->string('to_phase', 30)->nullable();
            $table->text('description')->nullable();
            $table->json('event_data')->nullable();
            $table->uuid('performed_by')->nullable();
            $table->string('performed_by_name', 200)->nullable();
            $table->uuid('work_order_id')->nullable();
            $table->timestamp('event_at');
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->index(['asset_id', 'event_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_lifecycle_events');
    }
};
