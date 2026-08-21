<?php

namespace App\Services\V1;

use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\LicenseAllocation;
use App\Models\V1\SoftwareLicense;
use App\Enums\V1\LicenseAllocationStatus;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

class LicenseService
{
    /**
     * @throws Throwable
     */
    public static function allocate(SoftwareLicense $license, Asset $asset, ?string $notes = null): LicenseAllocation
    {
        return DB::transaction(function () use ($license, $asset, $notes) {
            $lockedLicense = SoftwareLicense::whereKey($license->id)->lockForUpdate()->firstOrFail();
            if ($lockedLicense->available_seats <= 0) {
                throw new Exception("No available seats for license {$lockedLicense->name}");
            }

            $allocation = LicenseAllocation::create([
                'license_id' => $lockedLicense->id,
                'asset_id' => $asset->id,
                'allocated_at' => now(),
                'status' => LicenseAllocationStatus::ACTIVE,
                'notes' => $notes,
            ]);

            $lockedLicense->increment('used_seats');
            $license->refresh();
            AlertService::syncLicenseSeats($license);

            return $allocation;
        });

    }

    public static function revoke(LicenseAllocation $allocation): void
    {
        DB::transaction(function () use ($allocation): void {
            $lockedAllocation = LicenseAllocation::whereKey($allocation->id)->lockForUpdate()->firstOrFail();
            if (!$lockedAllocation->is_active) {
                return;
            }

            $license = SoftwareLicense::whereKey($lockedAllocation->license_id)->lockForUpdate()->firstOrFail();
            $lockedAllocation->status = 'revoked';
            $lockedAllocation->revoked_at = now();
            $lockedAllocation->save();

            if ($license->used_seats > 0) {
                $license->decrement('used_seats');
            }
            AlertService::syncLicenseSeats($license->fresh());

            $allocation->refresh();
        });
    }

    public static function allocateToUser(SoftwareLicense $license, User $user, ?string $notes = null): LicenseAllocation
    {
        return DB::transaction(function () use ($license, $user, $notes) {
            $lockedLicense = SoftwareLicense::whereKey($license->id)->lockForUpdate()->firstOrFail();
            if ($lockedLicense->available_seats <= 0) {
                throw new Exception("No available seats for license {$lockedLicense->name}");
            }

            $allocation = LicenseAllocation::create([
                'license_id' => $lockedLicense->id,
                'user_id' => $user->id,
                'allocated_at' => now(),
                'status' => LicenseAllocationStatus::ACTIVE,
                'notes' => $notes,
            ]);

            $lockedLicense->increment('used_seats');
            $license->refresh();
            AlertService::syncLicenseSeats($license);
            return $allocation;
        });
    }
}
