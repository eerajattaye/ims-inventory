<?php

namespace App\Models\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SlaDefinition extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $appends = ['response_time_hours', 'resolution_time_hours'];
    protected $casts = [
        'escalation_rules' => 'array',
        'notification_rules' => 'array',
        'penalty_terms' => 'array',
        'response_time_minutes' => 'integer',
        'resolution_time_minutes' => 'integer',
        'uptime_percentage_target' => 'integer',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForAsset($query)
    {
        return $query->where('applicable_to', 'asset');
    }

    public function scopeForWorkOrder($query)
    {
        return $query->where('applicable_to', 'work_order');
    }

    public function scopeCritical($query)
    {
        return $query->where('criticality', 'critical');
    }

    // Accessors
    public function getResponseTimeHoursAttribute(): float
    {
        return round($this->response_time_minutes / 60, 2);
    }

    public function getResolutionTimeHoursAttribute(): float
    {
        return round($this->resolution_time_minutes / 60, 2);
    }

    // Business Logic
    public function calculateResponseDeadline(?\Carbon\Carbon $from = null): \Carbon\Carbon
    {
        $start = $from ?? now();
        return $start->copy()->addMinutes($this->response_time_minutes);
    }

    public function calculateResolutionDeadline(?\Carbon\Carbon $from = null): \Carbon\Carbon
    {
        $start = $from ?? now();
        return $start->copy()->addMinutes($this->resolution_time_minutes);
    }

    public function isWithinResponseTime(?\Carbon\Carbon $timestamp): bool
    {
        if (!$timestamp) return true;
        return $timestamp->lte($this->calculateResponseDeadline($timestamp));
    }

    public function appliesToAsset(): bool
    {
        return $this->applicable_to === 'asset';
    }

    public function appliesToWorkOrder(): bool
    {
        return $this->applicable_to === 'work_order';
    }

    public function hasUptimeTarget(): bool
    {
        return $this->uptime_percentage_target !== null;
    }
}
