<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('depreciation_schedules', function (Blueprint $table): void {
            $table->date('last_depreciated_at')->nullable()->after('current_book_value');
        });
    }

    public function down(): void
    {
        Schema::table('depreciation_schedules', function (Blueprint $table): void {
            $table->dropColumn('last_depreciated_at');
        });
    }
};
