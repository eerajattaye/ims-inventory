<?php

namespace App\Services\V1;

use Exception;
use Throwable;
use App\Models\User;
use App\Models\V1\Asset;
use App\Enums\V1\AssetStatus;
use App\Models\V1\AssetTransfer;
use App\Enums\V1\TransferStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\DTOs\AssetTransferRequestDTO;
use App\Events\V1\AssetTransferApproved;
use App\Events\V1\AssetTransferCancelled;
use App\Events\V1\AssetTransferCompleted;
use App\Events\V1\AssetTransferRequested;

class AssetTransferService
{

    /**
     * @throws Throwable
     */
    public static function initializeTransfer(
        AssetTransfer $transfer
    ): void {

        DB::transaction(static function () use ($transfer): void {

            self::ensureNoActiveTransfer(
                asset: $transfer->asset,
                ignoreTransferId: $transfer->id
            );

            $fromLocation = $transfer->asset->location;

            throw_if(!$fromLocation, new Exception('Asset has no current location.'));

            throw_if(
                $fromLocation->id === $transfer->to_location_id,
                new Exception(
                    'Source and destination locations cannot be the same.'
                )
            );

            $transfer->update([
                'from_location_id' => $fromLocation->id,
                'requested_by' => auth()->id(),
                'status' => TransferStatus::PENDING,
                'expected_transfer_date' => now()->addDays(
                    config(
                        'ims.inventory.transfer_expected_days',
                        3
                    )
                ),
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Requested',
                user: auth()->user(),
                notes: $transfer->reason
            );

        });

        DB::afterCommit(static function () use ($transfer): void {
            AssetTransferRequested::dispatch($transfer, $transfer->reason);
        });
    }

    /**
     * Create transfer request
     *
     * @throws Exception|Throwable
     */
    public static function requestTransfer(AssetTransferRequestDTO $dto): AssetTransfer
    {
        return DB::transaction(static function () use ($dto) {
            Log::info('Creating transfer request for asset: ' . $dto->asset->id);
            self::ensureNoActiveTransfer($dto->asset);

            $fromLocation = $dto->asset->location;
            throw_if(!$fromLocation, 'Asset has no current location.');
            throw_if($fromLocation->id === $dto->toLocation->id, 'Source and destination locations cannot be the same.');

            /* @var $transfer AssetTransfer */
            $transfer = AssetTransfer::create([
                'asset_id' => $dto->asset->id,
                'from_location_id' => $dto->asset->location_id,
                'to_location_id' => $dto->toLocation->id,
                'reason' => $dto->reason,
                'requested_by' => Auth::id(),
                'status' => TransferStatus::PENDING,
                'transfer_method' => $dto->transferMethod,
                'tracking_number' => $dto->trackingNumber,
                'notes' => $dto->notes,
                'expected_transfer_date' => now()->addDays(
                    config(
                        'ims.inventory.transfer_expected_days',
                        3
                    )
                ),
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Requested',
                user: Auth::user(),
                notes: $dto->reason
            );

            AssetTransferRequested::dispatch(transfer: $transfer, reason: $transfer->reason);
            return $transfer;
        });
    }

    /**
     * Approve transfer
     *
     * @throws Exception
     * @throws Throwable
     */
    public static function approveTransfer(
        AssetTransfer $transfer,
        User $approver,
        ?string $notes = null
    ): void {

        throw_if(!$transfer->isPending(), 'Only pending transfers can be approved.');

        DB::transaction(static function () use ($transfer, $approver, $notes): void {

            $transfer->update([
                'status' => TransferStatus::APPROVED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'notes' => $notes,
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Approved',
                user: $approver,
                notes: $notes
            );

        });

        DB::afterCommit(static function () use ($transfer): void {

            AssetTransferApproved::dispatch($transfer);

        });
    }

    /**
     * Mark transfer as in transit
     *
     * @throws Exception
     * @throws Throwable
     */
    public static function markInTransit(
        AssetTransfer $transfer,
        User $shipper,
        ?string $trackingNumber = null,
        ?string $notes = null
    ): void {


        throw_if(!$transfer->isApproved(), 'Only approved transfers can be marked in transit.');

        DB::transaction(function () use ($transfer, $shipper, $trackingNumber, $notes): void {

            $transfer->update([
                'status' => TransferStatus::IN_TRANSIT,
                'tracking_number' => $trackingNumber
                    ?? $transfer->tracking_number,
            ]);

            $transfer->asset->update([
                'status' => AssetStatus::IN_TRANSIT,
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Shipped',
                user: $shipper,
                notes: $notes
                ?? "Tracking: {$transfer->tracking_number}"
            );

        });
    }

    /**
     * Complete transfer
     *
     * @throws Exception
     * @throws Throwable
     */
    public static function completeTransfer(
        AssetTransfer $transfer,
        User $receiver,
        ?array $verificationData = null,
        ?string $notes = null
    ): void {

        throw_if(!$transfer->isInTransit(), 'Only transfers in transit can be completed.');

        DB::transaction(function () use ($transfer, $receiver, $verificationData, $notes): void {

            $transfer->update([
                'status' => TransferStatus::COMPLETED,
                'actual_transfer_date' => now(),
                'verification_data' => $verificationData,
                'notes' => $notes,
            ]);

            $asset = $transfer->asset;

            $asset->update([
                'location_id' => $transfer->to_location_id,
                'status' => AssetStatus::IN_STORAGE,
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Received',
                user: $receiver,
                notes: $notes
            );

            AssetLifecycleService::logEvent(
                asset: $asset,
                eventType: 'transfer',
                description: sprintf(
                    'Asset transferred from %s to %s',
                    $transfer->fromLocation->name,
                    $transfer->toLocation->name
                ),
                eventData: [
                    'transfer_id' => $transfer->id,
                    'from_location' => $transfer->fromLocation->name,
                    'to_location' => $transfer->toLocation->name,
                ]
            );

        });

        DB::afterCommit(static function () use ($transfer): void {

            AssetTransferCompleted::dispatch($transfer);

        });
    }

    /**
     * Cancel transfer
     *
     * @throws Exception
     * @throws Throwable
     */
    public static function cancelTransfer(
        AssetTransfer $transfer,
        User $canceller,
        string $reason
    ): void {


        throw_if($transfer->isCompleted(), 'Completed transfers cannot be cancelled.');

        DB::transaction(static function () use ($transfer, $canceller, $reason): void {

            $transfer->update([
                'status' => TransferStatus::CANCELLED,
                'notes' => $reason,
            ]);

            $transfer->addChainOfCustodyEntry(
                action: 'Cancelled',
                user: $canceller,
                notes: $reason
            );

            /*
             * Optional:
             * Restore asset status if needed
             */
            if (
                $transfer->asset->status ===
                AssetStatus::IN_TRANSIT
            ) {

                $transfer->asset->update([
                    'status' => AssetStatus::IN_STORAGE,
                ]);
            }

        });

        DB::afterCommit(static function () use ($transfer, $reason): void {

            AssetTransferCancelled::dispatch(
                $transfer,
                $reason
            );

        });
    }

    /**
     * Prevent multiple active transfers
     *
     * @throws Exception
     * @throws Throwable
     */
    protected static function ensureNoActiveTransfer(Asset $asset, ?string $ignoreTransferId = null): void
    {
        $query = $asset->transfers()
            ->whereIn('status', [
                TransferStatus::PENDING->value,
                TransferStatus::APPROVED->value,
                TransferStatus::IN_TRANSIT->value,
            ]);

        if ($ignoreTransferId) {
            $query->whereKeyNot($ignoreTransferId);
        }


        if ($query->exists()) {
            throw new Exception(
                'Asset already has an active transfer request.'
            );
        }
    }
}
