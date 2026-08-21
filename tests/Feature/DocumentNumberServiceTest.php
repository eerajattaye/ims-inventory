<?php

use App\Services\V1\DocumentNumberService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::dropIfExists('document_sequences');
    Schema::create('document_sequences', function (Blueprint $table): void {
        $table->string('document_type', 50)->primary();
        $table->unsignedBigInteger('next_number')->default(1);
        $table->timestamps();
    });

    Carbon::setTestNow('2026-08-22 09:00:00');
});

afterEach(function (): void {
    Carbon::setTestNow();
    Schema::dropIfExists('document_sequences');
});

it('generates independent, sequential document numbers without relying on UUIDs', function (): void {
    expect(DocumentNumberService::next('procurement_order', 'PO'))->toBe('PO-2026-0001')
        ->and(DocumentNumberService::next('procurement_order', 'PO'))->toBe('PO-2026-0002')
        ->and(DocumentNumberService::next('work_order', 'WO'))->toBe('WO-2026-0001');
});
