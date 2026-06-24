<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE software_licenses
            ADD CONSTRAINT chk_total_seats
            CHECK (total_seats >= 0)
        ");

        DB::statement("
            ALTER TABLE software_licenses
            ADD CONSTRAINT chk_used_seats
            CHECK (
                used_seats >= 0
                AND used_seats <= total_seats
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE software_licenses
            DROP CONSTRAINT chk_total_seats
        ");

        DB::statement("
            ALTER TABLE software_licenses
            DROP CONSTRAINT chk_used_seats
        ");
    }
};
