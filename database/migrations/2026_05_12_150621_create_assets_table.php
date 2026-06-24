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
        Schema::create('assets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('asset_type_id');
            $table->uuid('category_id');
            $table->string('asset_tag', 50)->unique();
            $table->string('serial_number', 100)->nullable()->index();
            $table->string('barcode', 100)->nullable()->unique();
            $table->string('rfid_tag', 100)->nullable()->unique();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'ordered', 'received', 'in_storage', 'deployed', 'in_use', 'under_maintenance', 'under_repair', 'reserved', 'disposed', 'pwnding_disposal', 'retired', 'lost', 'stolen', 'in_transit'])
                ->default('draft')->index();
            $table->enum('lifecycle_phase', ['procurement', 'receipt', 'deployment', 'operation', 'maintenance', 'upgrade', 'decommission', 'disposal'])
                ->default('procurement')->index();
            $table->enum('ownership', ['owned', 'leased', 'rented', 'loaned'])->default('owned');
            $table->uuid('location_id')->nullable();
            $table->uuid('rack_id')->nullable();
            $table->string('rack_position', 30)->nullable();
            $table->json('position_details')->nullable();
            $table->uuid('assigned_to_user_id')->nullable();
            $table->uuid('assigned_to_department_id')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->decimal('purchase_cost', 15, 2)->nullable();
            $table->decimal('current_value', 15, 2)->nullable();
            $table->decimal('salvage_value', 15, 2)->nullable();
            $table->decimal('replacement_cost', 15, 2)->nullable();
            $table->decimal('insurance_value', 15, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->date('purchase_date')->nullable();
            $table->date('deployment_date')->nullable();
            $table->date('end_of_life_date')->nullable();
            $table->date('end_of_support_date')->nullable();
            $table->date('lease_end_date')->nullable();
            $table->string('depreciation_method', 30)->nullable();
            $table->integer('useful_life_months')->nullable();
            $table->decimal('monthly_depreciation', 15, 2)->nullable();
            $table->decimal('accumulated_depreciation', 15, 2)->default(0);
            $table->uuid('vendor_id')->nullable();
            $table->uuid('procurement_order_id')->nullable();
            $table->string('purchase_order_number', 50)->nullable();
            $table->string('invoice_number', 50)->nullable();
            $table->boolean('warranty_active')->default(true);
            $table->string('ip_address', 45)->nullable();
            $table->string('mac_address', 17)->nullable();
            $table->json('network_configuration')->nullable();
            $table->json('firmware_info')->nullable();
            $table->string('os_version', 100)->nullable();
            $table->json('custom_attributes')->nullable();
            $table->json('metadata')->nullable();
            $table->uuid('parent_asset_id')->nullable();
            $table->date('last_audit_date')->nullable();
            $table->date('next_audit_date')->nullable();
            $table->uuid('last_audit_by')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->integer('maintenance_interval_days')->default(90);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('asset_type_id')->references('id')->on('asset_types')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('asset_categories')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
            $table->foreign('rack_id')->references('id')->on('racks')->onDelete('set null');
            $table->foreign('assigned_to_department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
            $table->foreign('parent_asset_id')->references('id')->on('assets')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
