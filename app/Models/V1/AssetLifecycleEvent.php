<?php

namespace App\Models\V1;

use App\Enums\V1\AssetStatus;
use App\Enums\V1\EventType;
use App\Enums\V1\LifecyclePhase;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLifecycleEvent extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $casts = [
        'event_type' => EventType::class,
        'event_data' => 'array',
        'event_at' => 'datetime',
        'from_status' => AssetStatus::class,
        'to_status' => AssetStatus::class,
        'from_phase' => LifecyclePhase::class,
        'to_phase' => LifecyclePhase::class
    ];
    protected $appends = ['transition_description'];

    protected static function booted(): void
    {
        static::saving(static function (self $event): void {
            // Autofill denormalized name for faster reporting queries
            if ($event->performed_by && !$event->performed_by_name) {
                $event->performed_by_name = User::find($event->performed_by)?->name ?? 'System';
            }
        });
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function performedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    // Scopes
    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId)->orderByDesc('event_at');
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('event_at', '>=', now()->subDays($days));
    }

    public function scopeStatusChanges($query)
    {
        return $query->whereNotNull('from_status')->whereNotNull('to_status');
    }

    // Accessors & Helpers
    public function getTransitionDescriptionAttribute(): string
    {
        $status = $this->from_status && $this->to_status
            ? "{$this->from_status->value} → {$this->to_status->value}"
            : null;
        $phase = $this->from_phase && $this->to_phase
            ? "{$this->from_phase->value} → {$this->to_phase->value}"
            : null;

        return collect([$status, $phase])->filter()->join(' | ') ?: $this->event_type->value;
    }

    public function isStatusChange(): bool
    {
        return $this->from_status !== null && $this->to_status !== null;
    }

    public function isPhaseChange(): bool
    {
        return $this->from_phase !== null && $this->to_phase !== null;
    }
}
