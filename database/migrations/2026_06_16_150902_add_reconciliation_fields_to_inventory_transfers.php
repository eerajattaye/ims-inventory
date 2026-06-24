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
        Schema::table('inventory_transfers', function (Blueprint $table) {
            $table->integer('received_quantity')->nullable()->after('quantity');
            $table->boolean('is_reconciled')->default(false)->after('received_at');
            $table->timestamp('reconciled_at')->nullable()->after('is_reconciled');
            $table->uuid('reconciled_by')->nullable()->after('reconciled_at');
            $table->text('reconciliation_notes')->nullable()->after('reconciled_by');

            $table->foreign('reconciled_by')->references('id')->on('users')->onDelete('set null');
            $table->index('is_reconciled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_transfers', function (Blueprint $table) {
            $table->dropForeign(['reconciled_by']);
            $table->dropColumn([
                'received_quantity',
                'is_reconciled',
                'reconciled_at',
                'reconciled_by',
                'reconciliation_notes',
            ]);
        });
    }
};
