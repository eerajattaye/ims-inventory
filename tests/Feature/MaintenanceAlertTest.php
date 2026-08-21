<?php

use App\Enums\V2\AlertStatus;
use App\Models\User;
use App\Models\V1\Alert;
use App\Models\V1\Asset;
use App\Services\V1\AlertService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

beforeEach(function (): void {
    Schema::dropIfExists('alerts');
    Schema::create('alerts', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('asset_id')->nullable();
        $table->string('alert_type');
        $table->string('severity');
        $table->string('title');
        $table->text('message');
        $table->json('alert_data')->nullable();
        $table->string('status')->default('active');
        $table->uuid('acknowledged_by')->nullable();
        $table->timestamp('acknowledged_at')->nullable();
        $table->uuid('resolved_by')->nullable();
        $table->timestamp('resolved_at')->nullable();
        $table->timestamp('triggered_at');
        $table->timestamp('expires_at')->nullable();
        $table->json('notification_channels')->nullable();
        $table->boolean('is_recurring')->default(false);
        $table->timestamps();
    });
    Event::fake();
});

afterEach(function (): void {
    Schema::dropIfExists('alerts');
});

test('maintenance due alerts are idempotent per active asset alert', function (): void {
    $asset = (new Asset())->forceFill([
        'id' => (string) Str::uuid(),
        'name' => 'Core Router',
        'asset_tag' => 'AST-100',
        'next_maintenance_date' => now()->subDay(),
    ]);

    AlertService::maintenanceDue($asset);
    AlertService::maintenanceDue($asset);

    expect(Alert::count())->toBe(1)
        ->and(Alert::first()->alert_type)->toBe('maintenance_due')
        ->and(Alert::first()->status)->toBe(AlertStatus::ACTIVE);
});

test('alert resolve and dismiss persist enum values', function (): void {
    $user = (new User())->forceFill(['id' => (string) Str::uuid(), 'name' => 'Manager']);
    $alert = AlertService::create([
        'alert_type' => 'test',
        'severity' => 'low',
        'title' => 'Test Alert',
        'message' => 'Test',
    ]);

    $alert->resolve($user);
    expect($alert->fresh()->status)->toBe(AlertStatus::RESOLVED);

    $alert->dismiss();
    expect($alert->fresh()->status)->toBe(AlertStatus::DISMISSED);
});
