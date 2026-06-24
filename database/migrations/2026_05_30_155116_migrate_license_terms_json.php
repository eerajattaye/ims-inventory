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
        $licenses = DB::table('software_licenses')
            ->whereNotNull('terms')
            ->get();

        foreach ($licenses as $license) {
            $terms = json_decode($license->terms, true);
            if (!is_array($terms)) {
                continue;
            }

            DB::table('software_licenses')
                ->where('id', $license->id)
                ->update([
                    'renewal_type' => $terms['renewal_type'] ?? null,
                    'auto_renew' => $terms['auto_renew'] ?? false,
                    'support_level' => $terms['support_level'] ?? null,
                    'termination_notice_days' => $terms['termination_notice_days'] ?? null,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
