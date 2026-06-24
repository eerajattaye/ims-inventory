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
        Schema::create('work_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('work_order_number', 50)->unique();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->enum('type', ['incident', 'problem', 'change', 'release', 'maintenance', 'installation', 'decommission', 'audit'])->index();
            $table->enum('status', ['draft', 'submitted', 'approved', 'in_progress', 'on_hold', 'completed', 'closed', 'cancelled'])->default('draft')->index();
            $table->enum('priority', ['p1', 'p2', 'p3', 'p4'])->default('p3')->index();
            $table->enum('impact', ['high', 'medium', 'low'])->default('medium');
            $table->enum('urgency', ['high', 'medium', 'low'])->default('medium');
            $table->uuid('asset_id')->nullable();
            $table->uuid('location_id')->nullable();
            $table->uuid('requested_by')->nullable();
            $table->uuid('assigned_to')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->uuid('department_id')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('sla_response_by')->nullable();
            $table->timestamp('sla_resolve_by')->nullable();
            $table->decimal('estimated_cost', 15, 2)->nullable();
            $table->decimal('actual_cost', 15, 2)->nullable();
            $table->json('affected_services')->nullable();
            $table->json('change_plan')->nullable();
            $table->json('rollback_plan')->nullable();
            $table->json('testing_plan')->nullable();
            $table->json('implementation_notes')->nullable();
            $table->json('approval_chain')->nullable();
            $table->json('custom_fields')->nullable();
            $table->uuid('parent_work_order_id')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_pattern', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('set null');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('parent_work_order_id')->references('id')->on('work_orders')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
