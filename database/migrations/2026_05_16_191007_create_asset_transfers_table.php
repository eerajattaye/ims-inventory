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
        Schema::create('asset_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->uuid('from_location_id');
            $table->uuid('to_location_id');
            $table->string('status')->default('pending'); // pending, approved, in_transit, completed, cancelled
            $table->text('reason')->nullable();
            $table->uuid('requested_by');
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('expected_transfer_date')->nullable();
            $table->timestamp('actual_transfer_date')->nullable();
            $table->text('chain_of_custody')->nullable(); // JSON or text tracking handoffs
            $table->string('transfer_method')->nullable(); // courier, internal, shipped
            $table->string('tracking_number')->nullable();
            $table->text('notes')->nullable();
            $table->json('verification_data')->nullable(); // recipient signature, photos, etc.
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('from_location_id')->references('id')->on('locations');
            $table->foreign('to_location_id')->references('id')->on('locations');
            $table->foreign('requested_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_transfers');
    }
};
