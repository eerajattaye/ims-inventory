<?php

namespace App\Models\V1;

use App\Enums\V1\TransferStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetTransfer extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'chain_of_custody' => 'array',
        'verification_data' => 'array',
        'approved_at' => 'datetime',
        'expected_transfer_date' => 'datetime',
        'actual_transfer_date' => 'datetime',
        'status' => TransferStatus::class
    ];
    protected $appends = ['days_in_transit', 'is_overdue'];

    // Relationships
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', TransferStatus::PENDING);
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', TransferStatus::IN_TRANSIT);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', TransferStatus::COMPLETED);
    }

    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId)->orderByDesc('created_at');
    }

    // Accessors
    public function getDaysInTransitAttribute(): ?int
    {
        if ($this->status !== TransferStatus::IN_TRANSIT || !$this->actual_transfer_date) {
            return null;
        }
        return now()->diffInDays($this->actual_transfer_date, false);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->expected_transfer_date
            && $this->expected_transfer_date->isPast()
            && in_array($this->status, [TransferStatus::PENDING, TransferStatus::APPROVED, TransferStatus::IN_TRANSIT], true);
    }

    // Business Logic
    public function isPending(): bool
    {
        return $this->status === TransferStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === TransferStatus::APPROVED;
    }

    public function isInTransit(): bool
    {
        return $this->status === TransferStatus::IN_TRANSIT;
    }

    public function isCompleted(): bool
    {
        return $this->status === TransferStatus::COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === TransferStatus::CANCELLED;
    }


    public function addChainOfCustodyEntry(
        string  $action,
        User    $user,
        ?string $notes = null
    ): void
    {
        $chain = $this->chain_of_custody ?? [];
        $chain[] = [
            'timestamp' => now()->toISOString(),
            'action' => $action,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'notes' => $notes,
        ];
        $this->chain_of_custody = $chain;
        $this->saveQuietly();
    }
}
