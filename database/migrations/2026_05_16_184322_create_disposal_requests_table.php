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
        Schema::create('disposal_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->string('disposal_method'); // sell, donate, scrap, recycle, return_to_vendor
            $table->string('status')->default('pending'); // pending, approved, rejected, completed
            $table->text('reason')->nullable();
            $table->decimal('estimated_salvage_value', 15, 2)->nullable();
            $table->decimal('actual_realized_value', 15, 2)->nullable();
            $table->decimal('disposal_cost', 15, 2)->nullable();
            $table->json('financial_impact')->nullable(); // book value, accumulated depreciation, gain/loss
            $table->boolean('data_sanitized')->default(false);
            $table->string('data_sanitization_method')->nullable(); // wipe, degauss, shred, etc.
            $table->string('certificate_of_destruction')->nullable(); // file path
            $table->string('environmental_compliance_number')->nullable();
            $table->uuid('requested_by');
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->uuid('completed_by')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('approval_chain')->nullable(); // multi-level approval data
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('requested_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('completed_by')->references('id')->on('users')->onDelete('set null');

            $table->index('status');
            $table->index('disposal_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposal_requests');
    }
};
