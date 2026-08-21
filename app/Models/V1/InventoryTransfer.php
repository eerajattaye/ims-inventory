<?php

namespace App\Models\V1;

use App\Enums\V1\InventoryTransferStatus;
use App\Models\User;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransfer extends Model
{
    use HasAuditLog, HasUuids;

    protected $guarded = [];

    protected $casts = [
        'transfer_cost' => 'decimal:2',
        'expected_delivery_date' => 'date',
        'delay_notification_sent_at' => 'datetime',
        'actual_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'received_at' => 'datetime',
        'metadata' => 'array',
        'quantity' => 'integer',
        'chain_of_custody' => 'array',
        'status' => InventoryTransferStatus::class,
        'is_reconciled' => 'boolean',
        'reconciled_at' => 'datetime',
        'received_quantity' => 'integer',
    ];

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class, 'to_warehouse_id');
    }

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_delivery_date', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled']);
    }

    // Accessors
    public function getIsOverdueAttribute(): bool
    {
        return $this->expected_delivery_date &&
            $this->expected_delivery_date->isPast() &&
            ! in_array($this->status, [
                InventoryTransferStatus::COMPLETED,
                InventoryTransferStatus::CANCELLED,
            ], true);
    }

    public function getDaysInTransitAttribute(): ?int
    {
        if ($this->status !== InventoryTransferStatus::IN_TRANSIT || ! $this->approved_at) {
            return null;
        }

        return now()->diffInDays($this->approved_at, false);
    }

    // Business Logic
    public function isPending(): bool
    {
        return $this->status === InventoryTransferStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === InventoryTransferStatus::APPROVED;
    }

    public function isInTransit(): bool
    {
        return $this->status === InventoryTransferStatus::IN_TRANSIT;
    }

    public function isCompleted(): bool
    {
        return $this->status === InventoryTransferStatus::COMPLETED;
    }

    public function isRejected(): bool
    {
        return $this->status === InventoryTransferStatus::REJECTED;
    }

    public function canBeApproved(): bool
    {
        return $this->status === InventoryTransferStatus::PENDING;
    }

    public function canBeReceived(): bool
    {
        return in_array($this->status, [
            InventoryTransferStatus::APPROVED,
            InventoryTransferStatus::IN_TRANSIT,
        ], true);
    }

    public function markAsInTransit(?User $approvedBy = null): void
    {
        if (! $this->canBeApproved()) {
            throw new \LogicException('Only pending transfers can be marked in transit.');
        }
        $this->update([
            'status' => InventoryTransferStatus::IN_TRANSIT,
            'approved_by' => $approvedBy?->id,
            'approved_at' => now(),
        ]);
    }

    public function markAsReceived(User $receivedBy, ?string $notes = null): void
    {
        if (! $this->canBeReceived()) {
            throw new \LogicException('Only approved or in-transit transfers can be received.');
        }
        $this->update([
            'status' => InventoryTransferStatus::COMPLETED,
            'received_by' => $receivedBy->id,
            'received_at' => now(),
            'notes' => $notes ? "$this->notes\n[Received]: $notes" : $this->notes,
        ]);
    }

    /**
     * Add entry to chain of custody
     */
    public function addChainOfCustodyEntry(string $action, User $user, ?string $notes = null): void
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

    /**
     * Get days remaining until expected delivery
     */
    public function getDaysRemainingAttribute(): ?int
    {
        if (! $this->expected_delivery_date || $this->isCompleted()) {
            return null;
        }
        $days = now()->diffInDays($this->expected_delivery_date, false);

        return max(0, $days);
    }

    /**
     * Check if transfer is delayed
     */
    public function isDelayed(): bool
    {
        if (! $this->isInTransit() && ! $this->isApproved()) {
            return false;
        }
        if (! $this->expected_delivery_date) {
            return false;
        }

        return now()->greaterThan($this->expected_delivery_date) && ! $this->isCompleted();
    }

    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    public function isReconciled(): bool
    {
        return $this->is_reconciled;
    }

    public function hasQuantityDiscrepancy(): bool
    {
        if (! $this->isCompleted() || $this->received_quantity === null) {
            return false;
        }

        return $this->received_quantity !== $this->quantity;
    }
}
