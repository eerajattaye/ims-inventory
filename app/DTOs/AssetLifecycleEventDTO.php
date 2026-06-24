<?php

namespace App\DTOs;

use App\Enums\V1\AssetStatus;
use App\Enums\V1\LifecyclePhase;
use App\Models\V1\Asset;
use Illuminate\Support\Carbon;

class AssetLifecycleEventDTO
{
    public function __construct(
        public Asset $asset,
        public string $eventType,
        public ?AssetStatus $fromStatus = null,
        public ?AssetStatus $toStatus = null,
        public ?LifecyclePhase $fromPhase = null,
        public ?LifecyclePhase $toPhase = null,
        public ?string $description = null,
        public ?array $eventData = null,
        public ?string $workOrderId = null,
        public ?string $approvalId = null,
        public ?int $performedBy = null,
        public ?string $performedByName = null,
        public ?Carbon $eventAt = null,
    ) {
    }

    /**
     * Flexible factory method (preferred for most use cases)
     */
    public static function make(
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
        ?string $performedByName = null,
        ?Carbon $eventAt = null,
    ): self {
        return new self(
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
            performedByName: $performedByName,
            eventAt: $eventAt,
        );
    }

    /**
     * Helper for status change events
     */
    public static function forStatusChange(
        Asset $asset,
        AssetStatus $newStatus,
        ?string $description = null,
        ?string $workOrderId = null,
        ?string $approvalId = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): self {
        return self::make(
            asset: $asset,
            eventType: 'status_change',
            fromStatus: AssetStatus::tryFrom($asset->status->value),
            toStatus: $newStatus,
            fromPhase: LifecyclePhase::tryFrom($asset->lifecycle_phase->value),
            toPhase: LifecyclePhase::tryFrom($asset->lifecycle_phase->value), // Phase unchanged in status change
            description: $description,
            eventData: $eventData,
            workOrderId: $workOrderId,
            approvalId: $approvalId,
            performedBy: $performedBy,
        );
    }

    /**
     * Helper for phase change events
     */
    public static function forPhaseChange(
        Asset $asset,
        LifecyclePhase $newPhase,
        ?string $description = null,
        ?string $workOrderId = null,
        ?array $eventData = null,
        ?int $performedBy = null,
    ): self {
        return self::make(
            asset: $asset,
            eventType: 'phase_change',
            fromPhase: LifecyclePhase::tryFrom($asset->lifecycle_phase),
            toPhase: $newPhase,
            description: $description,
            eventData: $eventData,
            workOrderId: $workOrderId,
            performedBy: $performedBy,
        );
    }

    /**
     * Convert DTO to array for Eloquent create/update (null-safe enum → value)
     */
    public function toArray(): array
    {
        return array_filter([
            'asset_id' => $this->asset->id,
            'event_type' => $this->eventType,
            'from_status' => $this->fromStatus?->value,
            'to_status' => $this->toStatus?->value,
            'from_phase' => $this->fromPhase?->value,
            'to_phase' => $this->toPhase?->value,
            'description' => $this->description,
            'event_data' => $this->eventData,
            'performed_by' => $this->performedBy,
            'performed_by_name' => $this->performedByName,
            'work_order_id' => $this->workOrderId,
            'approval_id' => $this->approvalId,
            'event_at' => $this->eventAt ?? now(),
        ], fn($value) => $value !== null);
    }
}
