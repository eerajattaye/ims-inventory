<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maintenance_parts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('maintenance_record_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('part_name');
            $table->string('part_number')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE maintenance_parts
            ADD CONSTRAINT chk_mp_quantity
            CHECK (quantity > 0)
        ");

        DB::statement("
            ALTER TABLE maintenance_parts
            ADD CONSTRAINT chk_mp_unit_cost
            CHECK (unit_cost >= 0)
        ");

        DB::statement("
            ALTER TABLE maintenance_parts
            ADD CONSTRAINT chk_mp_total_cost
            CHECK (total_cost >= 0)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_parts');
        DB::statement("
            ALTER TABLE maintenance_parts
            DROP CHECK chk_mp_quantity
        ");

        DB::statement("
            ALTER TABLE maintenance_parts
            DROP CHECK chk_mp_unit_cost
        ");

        DB::statement("
            ALTER TABLE maintenance_parts
            DROP CHECK chk_mp_total_cost
        ");
    }
};
