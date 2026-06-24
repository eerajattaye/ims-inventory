<?php

namespace App\Models\V1;

use App\Models\User;
use App\Enums\V1\WorkOrderTaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderTask extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $appends = ['is_overdue', 'progress_percentage', 'time_taken_minutes'];

    protected $casts = [
        'checklist' => 'array',
        'task_data' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'status' => WorkOrderTaskStatus::class,
        'sort_order' => 'integer',
        'estimated_minutes' => 'integer',
        'actual_minutes' => 'integer',
    ];

    protected static function booted(): void
    {
        // Optional: Auto-complete parent work order when all tasks are done
        static::updated(function (self $task): void {
            if ($task->status === WorkOrderTaskStatus::COMPLETED) {
                $workOrder = $task->workOrder;
                if ($workOrder && $workOrder->tasks()
                        ->whereNotIn('status', [
                            WorkOrderTaskStatus::COMPLETED,
                            WorkOrderTaskStatus::SKIPPED,
                        ])->count() === 0) {
                    // $workOrder->complete(); // Uncomment if desired
                }
            }
        });
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function assignedToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', WorkOrderTaskStatus::PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', WorkOrderTaskStatus::COMPLETED);
    }

    public function scopeAssignedTo($query, string $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    // Accessors
    public function getIsOverdueAttribute(): bool
    {
        if (in_array($this->status, [
            WorkOrderTaskStatus::COMPLETED,
            WorkOrderTaskStatus::SKIPPED,
            WorkOrderTaskStatus::FAILED,
        ], true)) {
            return false;
        }
        return $this->workOrder?->due_at?->isPast() ?? false;
    }

    public function getProgressPercentageAttribute(): float
    {
        return match ($this->status) {
            WorkOrderTaskStatus::COMPLETED => 100.0,
            WorkOrderTaskStatus::IN_PROGRESS => 50.0,
            default => 0.0,
        };
    }

    public function getTimeTakenMinutesAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) return null;
        return $this->started_at->diffInMinutes($this->completed_at);
    }

    // Business Logic
    public function canStart(): bool
    {
        return $this->status === WorkOrderTaskStatus::PENDING;
    }

    public function canComplete(): bool
    {
        return in_array($this->status, [
            WorkOrderTaskStatus::PENDING,
            WorkOrderTaskStatus::IN_PROGRESS,
        ], true);
    }

    public function start(): void
    {
        if (!$this->canStart()) {
            throw new \LogicException('Only pending tasks can be started.');
        }

        $this->status = WorkOrderTaskStatus::IN_PROGRESS;
        $this->started_at = now();
        $this->saveQuietly();
    }

    public function complete(): void
    {
        if (!$this->canComplete()) {
            throw new \LogicException('Only pending or in-progress tasks can be completed.');
        }

        $this->status = WorkOrderTaskStatus::COMPLETED;
        $this->completed_at = now();

        if ($this->started_at) {
            $this->actual_minutes = $this->started_at->diffInMinutes(now());
        }

        $this->saveQuietly();
    }

    public function skip(?string $reason = null): void
    {
        if ($this->status !== WorkOrderTaskStatus::PENDING) return;

        $this->status = WorkOrderTaskStatus::SKIPPED;
        $this->task_data = array_merge(
            $this->task_data ?? [],
            ['skip_reason' => $reason, 'skipped_at' => now()->toISOString()]
        );
        $this->saveQuietly();
    }

    public function fail(?string $reason = null): void
    {
        if (!in_array($this->status, [
            WorkOrderTaskStatus::PENDING,
            WorkOrderTaskStatus::IN_PROGRESS,
        ], true)) return;

        $this->status = WorkOrderTaskStatus::FAILED;
        $this->task_data = array_merge(
            $this->task_data ?? [],
            ['failure_reason' => $reason, 'failed_at' => now()->toISOString()]
        );
        $this->saveQuietly();
    }

//    public function start(): void
//    {
//        $this->status = 'in_progress';
//        $this->started_at = now();
//        $this->save();
//    }
//
//    public function complete(): void
//    {
//        $this->status = 'completed';
//        $this->completed_at = now();
//        if ($this->started_at) {
//            $this->actual_minutes = now()->diffInMinutes($this->started_at);
//        }
//        $this->save();
//    }
}
