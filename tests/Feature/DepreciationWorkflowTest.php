<?php

use App\Models\V1\Asset;
use App\Services\V1\DepreciationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::dropIfExists('depreciation_schedules');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('audit_logs');

    Schema::create('audit_logs', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('user_id')->nullable();
        $table->string('user_name')->nullable();
        $table->string('user_email')->nullable();
        $table->string('action');
        $table->string('auditable_type');
        $table->uuid('auditable_id');
        $table->json('old_values')->nullable();
        $table->json('new_values')->nullable();
        $table->json('changed_fields')->nullable();
        $table->string('ip_address')->nullable();
        $table->string('user_agent')->nullable();
        $table->string('request_id')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });

    Schema::create('assets', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->decimal('purchase_cost', 15, 2)->nullable();
        $table->decimal('salvage_value', 15, 2)->nullable();
        $table->decimal('current_value', 15, 2)->nullable();
        $table->decimal('monthly_depreciation', 15, 2)->nullable();
        $table->decimal('accumulated_depreciation', 15, 2)->default(0);
        $table->unsignedInteger('useful_life_months')->nullable();
        $table->string('depreciation_method')->nullable();
        $table->date('purchase_date')->nullable();
        $table->date('deployment_date')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    Schema::create('depreciation_schedules', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('asset_id')->unique();
        $table->string('method');
        $table->decimal('purchase_cost', 15, 2);
        $table->decimal('salvage_value', 15, 2);
        $table->unsignedInteger('useful_life_months');
        $table->decimal('monthly_depreciation', 15, 2);
        $table->date('start_date');
        $table->date('end_date');
        $table->decimal('accumulated_depreciation', 15, 2)->default(0);
        $table->decimal('current_book_value', 15, 2);
        $table->date('last_depreciated_at')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    Carbon::setTestNow('2026-08-01 00:00:00');
});

afterEach(function (): void {
    Carbon::setTestNow();
    Schema::dropIfExists('depreciation_schedules');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('audit_logs');
});

it('calculates depreciation as of the accounting date without double posting', function (): void {
    $asset = Asset::withoutEvents(fn (): Asset => Asset::create([
        'purchase_cost' => 1200,
        'salvage_value' => 0,
        'useful_life_months' => 12,
        'depreciation_method' => 'straight_line',
        'purchase_date' => '2026-06-01',
    ]));

    $schedule = DepreciationService::generate($asset);

    expect((float) $schedule->accumulated_depreciation)->toBe(200.0)
        ->and((float) $asset->fresh()->current_value)->toBe(1000.0);

    DepreciationService::applyMonthly($asset->fresh());

    expect((float) $asset->fresh()->accumulated_depreciation)->toBe(200.0);

    DepreciationService::applyMonthly($asset->fresh(), Carbon::parse('2026-09-01'));

    expect((float) $asset->fresh()->accumulated_depreciation)->toBe(300.0)
        ->and((float) $asset->fresh()->current_value)->toBe(900.0);
});

it('automatically creates a schedule when a depreciable asset is saved', function (): void {
    activity()->disableLogging();

    $asset = Asset::create([
        'purchase_cost' => 600,
        'salvage_value' => 0,
        'useful_life_months' => 12,
        'depreciation_method' => 'straight_line',
        'purchase_date' => '2026-08-01',
    ]);

    activity()->enableLogging();

    expect($asset->depreciationSchedule()->exists())->toBeTrue()
        ->and((float) $asset->fresh()->current_value)->toBe(600.0);
});
