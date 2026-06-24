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
        Schema::table('users', function (Blueprint $table) {
            $table->string('type')->default('admin');
            $table->string('timezone')->default('UTC');
            $table->json('preferences')->nullable();
            $table->uuid('default_location_id')->nullable();
            $table->foreign('default_location_id')->references('id')->on('locations')->onDelete('set null');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
