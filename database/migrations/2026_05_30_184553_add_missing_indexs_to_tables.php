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
        Schema::table('tables', function (Blueprint $table) {
            // 1. Assets: For maintenance and audit dashboards
            Schema::table('assets', function (Blueprint $table) {
                $table->index('end_of_support_date');
                $table->index('next_maintenance_date');
                $table->index('next_audit_date');
            });

            // 2. Warranties: For "Expiring Soon" alerts
            Schema::table('warranties', function (Blueprint $table) {
                $table->index('end_date');
            });

            // 3. Software Licenses: For compliance and renewal alerts
            Schema::table('software_licenses', function (Blueprint $table) {
                $table->index('expiry_date');
            });

            // 4. Work Orders: For SLA tracking and overdue tasks
            Schema::table('work_orders', function (Blueprint $table) {
                $table->index('due_at');
                $table->index(['status', 'priority']); // Composite index for dashboard filtering
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex(['end_of_support_date']);
            $table->dropIndex(['next_maintenance_date']);
            $table->dropIndex(['next_audit_date']);
        });

        Schema::table('warranties', function (Blueprint $table) {
            $table->dropIndex(['end_date']);
        });

        Schema::table('software_licenses', function (Blueprint $table) {
            $table->dropIndex(['expiry_date']);
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropIndex(['due_at']);
            $table->dropIndex(['status', 'priority']);
        });
    }
};
