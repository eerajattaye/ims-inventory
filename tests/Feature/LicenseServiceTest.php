<?php

use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\Alert;
use App\Models\V1\LicenseAllocation;
use App\Models\V1\SoftwareLicense;
use App\Services\V1\LicenseService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

beforeEach(function (): void {
    Schema::dropIfExists('license_allocations');
    Schema::dropIfExists('software_licenses');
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

    Schema::create('software_licenses', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->string('name');
        $table->string('software_name');
        $table->string('type')->default('subscription');
        $table->integer('total_seats')->default(1);
        $table->integer('used_seats')->default(0);
        $table->string('status')->default('active');
        $table->date('expiry_date')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    Schema::create('license_allocations', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('license_id');
        $table->uuid('asset_id')->nullable();
        $table->uuid('user_id')->nullable();
        $table->date('allocated_at');
        $table->date('revoked_at')->nullable();
        $table->string('status')->default('active');
        $table->text('notes')->nullable();
        $table->timestamps();
    });

    Event::fake();
});

afterEach(function (): void {
    Schema::dropIfExists('license_allocations');
    Schema::dropIfExists('software_licenses');
    Schema::dropIfExists('alerts');
});

function makeSoftwareLicense(array $overrides = []): SoftwareLicense
{
    return SoftwareLicense::create(array_merge([
        'name' => 'Office Suite',
        'software_name' => 'Office Suite',
        'type' => 'subscription',
        'total_seats' => 2,
        'used_seats' => 0,
        'status' => 'active',
    ], $overrides));
}

test('license allocation to an asset increments used seats atomically', function (): void {
    $license = makeSoftwareLicense();
    $asset = new Asset(['id' => (string) Str::uuid()]);

    $allocation = LicenseService::allocate($license, $asset, 'Primary device');

    expect($allocation->asset_id)->toBe($asset->id)
        ->and($allocation->status->value)->toBe('active')
        ->and($license->fresh()->used_seats)->toBe(1)
        ->and($license->fresh()->available_seats)->toBe(1)
        ->and(Alert::where('alert_type', 'license_low_seats')->count())->toBe(1);
});

test('license allocation refuses to exceed total seats', function (): void {
    $license = makeSoftwareLicense(['total_seats' => 1, 'used_seats' => 1]);
    $user = (new User())->forceFill(['id' => (string) Str::uuid(), 'name' => 'Technician']);

    expect(fn() => LicenseService::allocateToUser($license, $user))
        ->toThrow(Exception::class, 'No available seats');

    expect(LicenseAllocation::count())->toBe(0)
        ->and($license->fresh()->used_seats)->toBe(1);
});

test('revoking an active allocation releases exactly one seat', function (): void {
    $license = makeSoftwareLicense(['used_seats' => 1]);
    $allocation = LicenseAllocation::create([
        'license_id' => $license->id,
        'user_id' => (string) Str::uuid(),
        'allocated_at' => now(),
        'status' => 'active',
    ]);

    LicenseService::revoke($allocation);
    LicenseService::revoke($allocation->fresh());

    expect($allocation->fresh()->status->value)->toBe('revoked')
        ->and($allocation->fresh()->revoked_at)->not->toBeNull()
        ->and($license->fresh()->used_seats)->toBe(0)
        ->and($license->fresh()->available_seats)->toBe(2);
});

test('low seat alert resolves when enough seats become available', function (): void {
    $license = makeSoftwareLicense(['total_seats' => 5, 'used_seats' => 1]);
    $allocation = LicenseAllocation::create([
        'license_id' => $license->id,
        'user_id' => (string) Str::uuid(),
        'allocated_at' => now(),
        'status' => 'active',
    ]);
    \App\Services\V1\AlertService::syncLicenseSeats($license);

    expect(Alert::where('status', 'active')->count())->toBe(1);

    LicenseService::revoke($allocation);

    expect(Alert::where('status', 'active')->count())->toBe(0)
        ->and(Alert::where('status', 'resolved')->count())->toBe(1);
});
