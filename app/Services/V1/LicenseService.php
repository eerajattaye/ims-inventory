<?php

namespace App\Services\V1;

use App\Events\LicenseLowSeats;
use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\LicenseAllocation;
use App\Models\V1\SoftwareLicense;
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
        if ($license->available_seats <= 0) {
            throw new Exception("No available seats for license {$license->name}");
        }
        return DB::transaction(function ($license, $asset, $notes) {
            $allocation = LicenseAllocation::create([
                'license_id' => $license->id,
                'asset_id' => $asset->id,
                'allocated_at' => now(),
                'notes' => $notes,
            ]);

            $license->decrement('available_seats');
            $license->increment('used_seats');

            // Checking available seat if below 5 then fire notification or event
            //        if ($license->available_seats <= 5) {
            //            event(new LicenseLowSeats($license));
            //        }

            return $allocation;
        });

    }

    public static function revoke(LicenseAllocation $allocation): void
    {
        $license = $allocation->license;
        $allocation->status = 'revoked';
        $allocation->revoked_at = now();
        $allocation->save();
        $license->increment('available_seats');
        $license->decrement('used_seats');
    }

    public static function allocateToUser(SoftwareLicense $license, User $user, ?string $notes = null): LicenseAllocation
    {
        if ($license->available_seats <= 0) {
            throw new \Exception("No available seats for license {$license->name}");
        }
        return DB::transaction(function ($license, $user, $notes) {
            $allocation = LicenseAllocation::create([
                'license_id' => $license->id,
                'user_id' => $user->id,
                'allocated_at' => now(),
                'notes' => $notes,
            ]);

            $license->decrement('available_seats');
            $license->increment('used_seats');
            return $allocation;
        });
    }
}
