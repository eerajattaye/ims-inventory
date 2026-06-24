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
        $records = DB::table('maintenance_records')
            ->whereNotNull('parts_replaced')
            ->get();

        foreach ($records as $record)
        {
            $parts = json_decode(
                $record->parts_replaced,
                true
            );

            if (! is_array($parts))
            {
                continue;
            }

            foreach ($parts as $part)
            {
                DB::table('maintenance_parts')
                    ->insert([
                        'id' => Str::uuid(),

                        'maintenance_record_id'
                        => $record->id,

                        'part_name'
                        => $part['part']
                            ?? 'Unknown',

                        'quantity'
                        => $part['quantity']
                            ?? 1,

                        'unit_cost'
                        => $part['cost']
                            ?? 0,

                        'total_cost'
                        => (
                            ($part['quantity'] ?? 1)
                            *
                            ($part['cost'] ?? 0)
                        ),

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('maintenance_parts')->truncate();
    }
};
