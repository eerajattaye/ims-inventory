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
        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_user_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('procurement_orders', function (Blueprint $table) {
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('asset_assignments', function (Blueprint $table) {
            $table->foreign('assigned_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('inventory_transactions', function (Blueprint $table) {
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('asset_lifecycle_events', function (Blueprint $table) {
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->foreign('acknowledged_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('resolved_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('license_allocations', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->foreign('assigned_to_user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('last_audit_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['assigned_to_user_id']);
            $table->dropForeign(['last_audit_by']);
        });
        Schema::table('license_allocations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::table('alerts', function (Blueprint $table) {
            $table->dropForeign(['acknowledged_by']);
            $table->dropForeign(['resolved_by']);
        });
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropForeign(['performed_by']);
        });
        Schema::table('asset_lifecycle_events', function (Blueprint $table) {
            $table->dropForeign(['performed_by']);
        });
        Schema::table('inventory_transactions', function (Blueprint $table) {
            $table->dropForeign(['performed_by']);
        });
        Schema::table('asset_assignments', function (Blueprint $table) {
            $table->dropForeign(['assigned_by']);
        });
        Schema::table('procurement_orders', function (Blueprint $table) {
            $table->dropForeign(['requested_by']);
            $table->dropForeign(['approved_by']);
        });
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropForeign(['requested_by']);
            $table->dropForeign(['assigned_to']);
            $table->dropForeign(['approved_by']);
        });
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_user_id']);
        });
    }
};
