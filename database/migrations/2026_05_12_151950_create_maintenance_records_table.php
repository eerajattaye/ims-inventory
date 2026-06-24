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
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->uuid('work_order_id')->nullable();
            $table->enum('type', ['preventive', 'corrective', 'emergency', 'predictive', 'inspection', 'calibration', 'firmware_update']);
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'deferred', 'cancelled'])->default('scheduled');
            $table->text('description');
            $table->text('findings')->nullable();
            $table->text('actions_taken')->nullable();
            $table->json('parts_replaced')->nullable();
            $table->json('costs')->nullable();
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->uuid('performed_by')->nullable();
            $table->uuid('vendor_id')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('downtime_minutes')->default(0);
            $table->json('checklist_results')->nullable();
            $table->json('attachments')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('work_order_id')->references('id')->on('work_orders')->onDelete('set null');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
