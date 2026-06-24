<?php

namespace App\Services\V1;

use App\DTOs\AssetLifecycleEventDTO;
use App\Enums\V1\AssetStatus;
use App\Enums\V1\LifecyclePhase;
use App\Models\V1\Asset;
use App\Models\V1\AssetLifecycleEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class AssetLifecycleService
{
    /**
     * Configurable status → phase mapping
     */
    protected static array $statusPhaseMap = [
        AssetStatus::ORDERED->value => LifecyclePhase::PROCUREMENT,
        AssetStatus::RECEIVED->value => LifecyclePhase::RECEIPT,
        AssetStatus::DEPLOYED->value => LifecyclePhase::DEPLOYMENT,
        AssetStatus::IN_USE->value => LifecyclePhase::OPERATION,
        AssetStatus::UNDER_MAINTENANCE->value => LifecyclePhase::MAINTENANCE,
        AssetStatus::RETIRED->value => LifecyclePhase::DECOMMISSION,
        AssetStatus::DISPOSED->value => LifecyclePhase::DISPOSAL,
    ];

    /**
     * Record lifecycle event using DTO (single source of truth)
     */
    public static function recordEvent(AssetLifecycleEventDTO $dto): AssetLifecycleEvent
    {
        return self::createEvent([
            'asset_id' => $dto->asset->id,
            'event_type' => $dto->eventType,
            'from_status' => $dto->fromStatus?->value,
            'to_status' => $dto->toStatus?->value,
            'from_phase' => $dto->fromPhase?->value,
            'to_phase' => $dto->toPhase?->value,
            'description' => $dto->description,
            'event_data' => $dto->eventData,
            'performed_by' => $dto->performedBy ?? Auth::id(),
            'performed_by_name' => $dto->performedByName ?? Auth::user()?->name,
            'work_order_id' => $dto->workOrderId,
            'approval_id' => $dto->approvalId,
            'event_at' => $dto->eventAt ?? now(),
        ]);
    }

    /**
     * Change asset status with auto phase transition
     * @throws Throwable
     */
    public static function changeStatus(
        Asset $asset,
        AssetStatus $newStatus,
        ?string $description = null,
        ?string $workOrderId = null,
        ?string $approvalId = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): AssetLifecycleEvent {
        return DB::transaction(function () use ($asset, $newStatus, $description, $workOrderId, $approvalId, $eventData, $performedBy) {
            $oldStatus = $asset->status;
            $oldPhase = $asset->lifecycle_phase;

            // Update status without firing model events (prevents recursion)
            $asset->status = $newStatus;
            $asset->saveQuietly();

            // Record the status change event via DTO
            $event = self::recordEvent(AssetLifecycleEventDTO::make(
                asset: $asset,
                eventType: 'status_change',
                fromStatus: $oldStatus,
                toStatus: $newStatus,
                fromPhase: $oldPhase,
                toPhase: $asset->lifecycle_phase,
                description: $description,
                eventData: $eventData,
                workOrderId: $workOrderId,
                approvalId: $approvalId,
                performedBy: $performedBy,
            ));

            // Handle auto phase transition (extracted for clarity)
            self::handleAutoPhaseTransition(
                asset: $asset,
                newStatus: $newStatus,
                description: $description,
                workOrderId: $workOrderId,
                performedBy: $performedBy,
            );

            return $event;
        });
    }

    /**
     * Change lifecycle phase with optional status sync
     * @throws Throwable
     */
    public static function changePhase(
        Asset $asset,
        LifecyclePhase $newPhase,
        ?string $description = null,
        ?string $workOrderId = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): AssetLifecycleEvent {
        return DB::transaction(function () use ($asset, $newPhase, $description, $workOrderId, $eventData, $performedBy) {
            $oldPhase = $asset->lifecycle_phase;

            // Update phase without firing model events
            $asset->lifecycle_phase = $newPhase;
            $asset->saveQuietly();

            return self::recordEvent(AssetLifecycleEventDTO::make(
                asset: $asset,
                eventType: 'phase_change',
                fromPhase: $oldPhase,
                toPhase: $newPhase,
                description: $description,
                eventData: $eventData,
                workOrderId: $workOrderId,
                performedBy: $performedBy,
            ));
        });
    }

    /**
     * Generic lifecycle logger (simplified wrapper)
     */
    public static function logEvent(
        Asset $asset,
        string $eventType,
        ?AssetStatus $fromStatus = null,
        ?AssetStatus $toStatus = null,
        ?LifecyclePhase $fromPhase = null,
        ?LifecyclePhase $toPhase = null,
        ?string $description = null,
        ?array $eventData = null,
        ?string $workOrderId = null,
        ?string $approvalId = null,
        ?int $performedBy = null,
    ): AssetLifecycleEvent {
        return self::recordEvent(AssetLifecycleEventDTO::make(
            asset: $asset,
            eventType: $eventType,
            fromStatus: $fromStatus,
            toStatus: $toStatus,
            fromPhase: $fromPhase,
            toPhase: $toPhase,
            description: $description,
            eventData: $eventData,
            workOrderId: $workOrderId,
            approvalId: $approvalId,
            performedBy: $performedBy,
        ));
    }

    /**
     * Log an asset assignment event
     */
    public static function logAssignment(
        Asset $asset,
        string $assignmentType,
        string $assignableName,
        string $assignedBy,
        ?string $workOrderId = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): AssetLifecycleEvent {
        return self::logEvent(
            asset: $asset,
            eventType: 'assignment',
            description: "Asset assigned to {$assignmentType}: {$assignableName}",
            eventData: array_merge([
                'assignment_type' => $assignmentType,
                'assignable_name' => $assignableName,
                'assigned_by' => $assignedBy,
            ], $eventData ?? []),
            workOrderId: $workOrderId,
            performedBy: $performedBy,
        );
    }

    /**
     * Log an asset return event
     */
    public static function logReturn(
        Asset $asset,
        string $assignmentType,
        string $assignableName,
        ?string $reason = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): AssetLifecycleEvent {
        return self::logEvent(
            asset: $asset,
            eventType: 'return',
            description: $reason ?? "Asset returned from {$assignmentType}: {$assignableName}",
            eventData: array_merge([
                'assignment_type' => $assignmentType,
                'assignable_name' => $assignableName,
            ], $eventData ?? []),
            performedBy: $performedBy,
        );
    }

    /**
     * Extracted: Handle automatic phase transition when status changes
     */
    protected static function handleAutoPhaseTransition(
        Asset $asset,
        AssetStatus $newStatus,
        ?string $description,
        ?string $workOrderId,
        ?int $performedBy,
    ): void {
        $targetPhase = static::$statusPhaseMap[$newStatus->value] ?? null;

        if ($targetPhase && $asset->lifecycle_phase !== $targetPhase->value) {
            self::changePhase(
                asset: $asset,
                newPhase: $targetPhase,
                description: $description ?? 'Auto-updated from status change',
                workOrderId: $workOrderId,
                performedBy: $performedBy,
            );
        }
    }

    /**
     * Extracted: Centralized event creation (DRY principle)
     */
    protected static function createEvent(array $attributes): AssetLifecycleEvent
    {
        return AssetLifecycleEvent::create(array_filter($attributes, fn($v) => $v !== null));
    }

    /**
     * Allow tests/config to override status→phase mapping
     */
    public static function setStatusPhaseMap(array $map): void
    {
        static::$statusPhaseMap = $map;
    }
}
