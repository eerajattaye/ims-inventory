<?php

namespace App\Services\V1;

use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    public static function next(string $documentType, string $prefix): string
    {
        return DB::transaction(static function () use ($documentType, $prefix): string {
            $sequence = DB::table('document_sequences')->where('document_type', $documentType)->lockForUpdate()->first();

            if (! $sequence) {
                DB::table('document_sequences')->insert([
                    'document_type' => $documentType,
                    'next_number' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $number = 1;
            } else {
                $number = $sequence->next_number;
                DB::table('document_sequences')->where('document_type', $documentType)->update([
                    'next_number' => $number + 1,
                    'updated_at' => now(),
                ]);
            }

            return sprintf('%s-%s-%04d', $prefix, now()->format('Y'), $number);
        });
    }
}
