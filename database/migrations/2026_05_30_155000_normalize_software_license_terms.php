<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('software_licenses', function (Blueprint $table) {

            $table->string('support_level')
                ->nullable()
                ->after('auto_renew');

            $table->integer('termination_notice_days')
                ->nullable()
                ->after('support_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('software_licenses', function (Blueprint $table) {
            $table->dropColumn([
                'support_level',
                'termination_notice_days',
            ]);
        });
    }
};
