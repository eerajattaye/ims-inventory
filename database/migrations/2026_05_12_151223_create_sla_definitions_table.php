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
        Schema::create('sla_definitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 255);
            $table->enum('applicable_to', ['asset', 'work_order', 'service']);
            $table->enum('criticality', ['critical', 'high', 'medium', 'low']);
            $table->integer('response_time_minutes');
            $table->integer('resolution_time_minutes');
            $table->integer('uptime_percentage_target')->nullable();
            $table->json('escalation_rules')->nullable();
            $table->json('notification_rules')->nullable();
            $table->json('penalty_terms')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sla_definitions');
    }
};
