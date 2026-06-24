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
        Schema::create('asset_dependencies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_id');
            $table->uuid('depends_on_asset_id');
            $table->enum('dependency_type', ['requires', 'powered_by', 'connected_to', 'upstream_of', 'downstream_of', 'clustered_with', 'backed_up_by', 'failover_for', 'part_of']);
            $table->enum('criticality', ['critical', 'high', 'medium', 'low'])->default('medium');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(
                ['asset_id', 'depends_on_asset_id', 'dependency_type'],
                'asset_dep_unique'
            );
            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('depends_on_asset_id')->references('id')->on('assets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_dependencies');
    }
};
