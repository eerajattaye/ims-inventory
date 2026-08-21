<?php

namespace App\Models\V1;

use App\Enums\V2\AlertStatus;
use App\Models\V1\Asset;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $casts = [
        'alert_data' => 'array',
        'notification_channels' => 'array',
        'triggered_at' => 'datetime',
        'expires_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
        'status' => AlertStatus::class
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function acknowledge(User $user): void
    {
        $this->status = AlertStatus::ACKNOWLEDGED->value;
        $this->acknowledged_by = $user->id;
        $this->acknowledged_at = now();
        $this->save();
    }

    public function resolve(User $user): void
    {
        $this->status = AlertStatus::RESOLVED->value;
        $this->resolved_by = $user->id;
        $this->resolved_at = now();
        $this->save();
    }

    public function dismiss(): void
    {
        $this->status = AlertStatus::DISMISSED->value;
        $this->save();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->gt($this->expires_at);
    }
}
