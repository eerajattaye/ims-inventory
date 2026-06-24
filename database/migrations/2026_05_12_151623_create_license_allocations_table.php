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
        Schema::create('license_allocations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('license_id');
            $table->uuid('asset_id')->nullable();
            $table->uuid('user_id')->nullable();
            $table->date('allocated_at');
            $table->date('revoked_at')->nullable();
            $table->enum('status', ['active', 'revoked', 'expired'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('license_id')->references('id')->on('software_licenses')->onDelete('cascade');
            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('license_allocations');
    }
};
