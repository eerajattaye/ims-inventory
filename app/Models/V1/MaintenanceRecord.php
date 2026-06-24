<?php

namespace App\Models\V1;

use App\Enums\V1\MaintenanceStatus;
use App\Enums\V1\MaintenanceType;
use App\Models\User;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRecord extends Model
{
    use HasUuids, HasAuditLog;

    protected $guarded = [];

    protected $appends = ['duration_minutes', 'is_overdue', 'total_parts_cost'];

    protected $casts = [
        'parts_replaced' => 'array',
        'costs' => 'array',
        'checklist_results' => 'array',
        'attachments' => 'array',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'next_maintenance_date' => 'date',
        'status' => MaintenanceStatus::class,
        'type' => MaintenanceType::class,
        'total_cost' => 'decimal:2',
        'downtime_minutes' => 'integer',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(MaintenancePart::class);
    }

    public function performedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', MaintenanceStatus::SCHEDULED);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', MaintenanceStatus::COMPLETED);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', MaintenanceStatus::COMPLETED)
            ->where('scheduled_at', '<', now());
    }

    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId)->orderByDesc('scheduled_at');
    }

    // Accessors
    public function getDurationMinutesAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) return null;
        return $this->started_at->diffInMinutes($this->completed_at);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->scheduled_at &&
            $this->scheduled_at->isPast() &&
            $this->status !== MaintenanceStatus::COMPLETED;
    }

    public function getTotalPartsCostAttribute(): float
    {
        return $this->parts()->sum('total_cost');
    }

    // Business Logic
    public function canStart(): bool
    {
        return $this->status === MaintenanceStatus::SCHEDULED;
    }

    public function canComplete(): bool
    {
        return in_array($this->status, [
            MaintenanceStatus::SCHEDULED,
            MaintenanceStatus::IN_PROGRESS,
        ], true);
    }

    public function start(): void
    {
        if (!$this->canStart()) return;
        $this->update(['status' => MaintenanceStatus::IN_PROGRESS, 'started_at' => now()]);
    }

    public function complete(): void
    {
        DB::transaction(function (): void {
            $this->status = MaintenanceStatus::COMPLETED;
            $this->completed_at = now();
            $this->saveQuietly();

            $asset = $this->asset;
            $asset->last_maintenance_date = now()->toDateString();
            $asset->next_maintenance_date = now()
                ->addDays($asset->maintenance_interval_days ?? 90)
                ->toDateString();
            $asset->saveQuietly();
        });
    }

    public function updateNextMaintenanceDate(): void
    {
        $last = $this->last_maintenance_date ?? $this->deployment_date ?? $this->purchase_date;
        if ($last && $this->maintenance_interval_days) {
            $this->next_maintenance_date = \Carbon\Carbon::parse($last)->addDays($this->maintenance_interval_days);
            $this->saveQuietly();
        }
    }
}
