<?php

namespace App\Models\V1;

use App\Enums\V1\WorkOrderPriority;
use App\Enums\V1\WorkOrderStatus;
use App\Enums\V1\WorkOrderType;
use App\Events\V1\WorkOrderCompleted;
use App\Models\BaseModel;
use App\Models\User;
use App\Services\SLAMonitorService;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class WorkOrder extends BaseModel
{
    use HasAuditLog;

    protected function casts(): array
    {
        return [
            'affected_services' => 'array',
            'change_plan' => 'array',
            'rollback_plan' => 'array',
            'testing_plan' => 'array',
            'implementation_notes' => 'array',
            'approval_chain' => 'array',
            'custom_fields' => 'array',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'closed_at' => 'datetime',
            'due_at' => 'datetime',
            'sla_response_by' => 'datetime',
            'sla_resolve_by' => 'datetime',
            'type' => WorkOrderType::class,
            'status' => WorkOrderStatus::class,
            'priority' => WorkOrderPriority::class,
            'estimated_cost' => 'decimal:2',
            'actual_cost' => 'decimal:2',
            'is_recurring' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updated(static function (self $workOrder): void {
            if (! $workOrder->isDirty('status') || $workOrder->status !== WorkOrderStatus::COMPLETED) {
                return;
            }

            // Fire completion event once
            if ($workOrder->getOriginal('status') !== WorkOrderStatus::COMPLETED) {
                event(new WorkOrderCompleted($workOrder));
            }

            // Auto-create maintenance record for maintenance work orders
            if (
                $workOrder->type === WorkOrderType::MAINTENANCE &&
                $workOrder->asset_id
            ) {
                DB::transaction(static function () use ($workOrder): void {
                    MaintenanceRecord::firstOrCreate([
                        'work_order_id' => $workOrder->id,
                    ], [
                        'asset_id' => $workOrder->asset_id,
                        'type' => 'preventive',
                        'status' => 'completed',
                        'description' => $workOrder->description ?? 'Auto-created from work order',
                        'completed_at' => $workOrder->completed_at ?? now(),
                        'total_cost' => $workOrder->actual_cost ?? 0,
                        'performed_by' => $workOrder->assigned_to,
                    ]);
                });
            }
        });
    }

    // Relationships
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function requestedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function assignedToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function submit(): void
    {
        if ($this->status !== WorkOrderStatus::DRAFT) {
            throw new \LogicException('Only draft work orders can be submitted.');
        }

        $this->update([
            'status' => WorkOrderStatus::SUBMITTED,
            'submitted_at' => now(),
        ]);
    }

    public function approve(User $approver): void
    {
        if ($this->status !== WorkOrderStatus::SUBMITTED) {
            throw new \LogicException('Only submitted work orders can be approved.');
        }

        $this->update([
            'status' => WorkOrderStatus::APPROVED,
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);

        SLAMonitorService::applySlaToWorkOrder($this);
    }

    public function parentWorkOrder(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_work_order_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(WorkOrderTask::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'work_order_id');
    }

    // Business Logic.
    public function isSlaMet(): bool
    {
        if ($this->sla_resolve_by && $this->completed_at) {
            return $this->completed_at <= $this->sla_resolve_by;
        }

        return true;
    }

    public function canBeApproved(): bool
    {
        return in_array($this->status, [
            WorkOrderStatus::DRAFT,
            WorkOrderStatus::SUBMITTED,
        ], true);
    }

    public function canStart(): bool
    {
        return $this->status === WorkOrderStatus::APPROVED;
    }

    public function canComplete(): bool
    {
        return in_array($this->status, [
            WorkOrderStatus::IN_PROGRESS,
            WorkOrderStatus::ON_HOLD,
        ], true);
    }

    public function start(): void
    {
        if (! $this->canStart()) {
            throw new \LogicException('Only approved work orders can be started.');
        }

        $this->update([
            'status' => WorkOrderStatus::IN_PROGRESS,
            'started_at' => now(),
        ]);
    }

    public function complete(?User $completedBy = null, ?string $notes = null): void
    {
        if (! $this->canComplete()) {
            throw new \LogicException('Work order cannot be completed in its current status.');
        }

        $this->update([
            'status' => WorkOrderStatus::COMPLETED,
            'completed_at' => now(),
            'custom_fields' => array_merge(
                $this->custom_fields ?? [],
                [
                    'completion_notes' => $notes,
                    'completed_by' => $completedBy?->id,
                    'completed_by_name' => $completedBy?->name,
                ]
            ),
        ]);

        // The model observer will automatically:
        // 1. Fire WorkOrderCompleted event
        // 2. Create MaintenanceRecord if type is maintenance
    }

    public function close(?string $closureNotes = null): void
    {
        if ($this->status !== WorkOrderStatus::COMPLETED) {
            throw new \LogicException('Only completed work orders can be closed.');
        }

        $this->update([
            'status' => WorkOrderStatus::CLOSED,
            'closed_at' => now(),
            'custom_fields' => array_merge(
                $this->custom_fields ?? [],
                ['closure_notes' => $closureNotes]
            ),
        ]);
    }

    public function cancel(?string $reason = null): void
    {
        if (in_array($this->status, [
            WorkOrderStatus::COMPLETED,
            WorkOrderStatus::CLOSED,
            WorkOrderStatus::CANCELLED,
        ], true)) {
            throw new \LogicException('Work order cannot be cancelled in its current status.');
        }

        $this->update([
            'status' => WorkOrderStatus::CANCELLED,
            'custom_fields' => array_merge(
                $this->custom_fields ?? [],
                ['cancellation_reason' => $reason]
            ),
        ]);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_at
            && $this->due_at->isPast()
            && ! in_array($this->status, [
                WorkOrderStatus::COMPLETED,
                WorkOrderStatus::CLOSED,
                WorkOrderStatus::CANCELLED,
            ], true);
    }

    public function getDaysSinceApprovalAttribute(): ?int
    {
        if (! $this->approved_at) {
            return null;
        }

        return now()->diffInDays($this->approved_at, false);
    }

    public function getDaysInTransitAttribute(): ?int
    {
        if ($this->status !== 'in_transit' || ! $this->approved_at) {
            return null;
        }

        return now()->diffInDays($this->approved_at, false);
    }
}
