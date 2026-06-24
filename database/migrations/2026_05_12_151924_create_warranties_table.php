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
        Schema::create('warranties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->uuid('vendor_id')->nullable();
            $table->string('warranty_number', 100)->nullable()->unique();
            $table->enum('type', ['manufacturer', 'extended', 'third_party', 'in_house']);
            $table->enum('coverage_level', ['full', 'partial', 'parts_only', 'labor_only']);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_months');
            $table->decimal('cost', 15, 2)->nullable();
            $table->json('terms')->nullable();
            $table->json('covered_components')->nullable();
            $table->json('exclusions')->nullable();
            $table->string('support_contact', 200)->nullable();
            $table->string('support_phone', 30)->nullable();
            $table->string('support_email', 100)->nullable();
            $table->enum('status', ['active', 'expired', 'voided', 'claimed'])->default('active');
            $table->json('claim_history')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
