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
        Schema::create('software_licenses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vendor_id')->nullable();
            $table->string('name', 255);
            $table->string('license_key', 500)->nullable();
            $table->string('software_name', 255);
            $table->string('version', 50)->nullable();
            $table->enum('type', ['perpetual', 'subscription', 'volume', 'site', 'enterprise', 'oem', 'open_source', 'trial']);
            $table->integer('total_seats')->default(1);
            $table->integer('used_seats')->default(0);
            $table->integer('available_seats')->default(1);
            $table->date('purchase_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('cost_per_seat', 15, 2)->nullable();
            $table->decimal('total_cost', 15, 2)->nullable();
            $table->string('renewal_type', 30)->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->enum('status', ['active', 'expired', 'suspended', 'revoked'])->default('active');
            $table->json('terms')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software_licenses');
    }
};
