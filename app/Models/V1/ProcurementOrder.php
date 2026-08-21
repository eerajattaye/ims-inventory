<?php

namespace App\Models\V1;


use App\Enums\V1\ProcurementOrderStatus;
use App\Enums\V1\ProcurementOrderType;
use App\Models\BaseModel;
use App\Models\User;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ProcurementOrder extends BaseModel
{
    use HasAuditLog;

    protected $appends = ['is_fully_received', 'pending_items_count', 'is_overdue'];

    protected function casts(): array
    {
        return [
            'payment_terms' => 'array',
            'shipping_info' => 'array',
            'approval_history' => 'array',
            'order_date' => 'date',
            'expected_delivery_date' => 'date',
            'actual_delivery_date' => 'date',
            'approved_at' => 'datetime',
            'type' => ProcurementOrderType::class,
            'status' => ProcurementOrderStatus::class,
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function requestedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProcurementItem::class);
    }

    public function defaultWarehouse(): BelongsTo
    {
        return $this->belongsTo(InventoryWarehouse::class, 'default_warehouse_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'procurement_order_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereIn('status', [
            ProcurementOrderStatus::SUBMITTED,
            ProcurementOrderStatus::APPROVED,
            ProcurementOrderStatus::ORDERED,
        ]);
    }

    public function scopeReceived($query)
    {
        return $query->where('status', ProcurementOrderStatus::RECEIVED);
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_delivery_date', '<', now())
            ->whereNotIn('status', [
                ProcurementOrderStatus::RECEIVED,
                ProcurementOrderStatus::CLOSED,
                ProcurementOrderStatus::CANCELLED,
            ]);
    }

    // Accessors
    public function getIsFullyReceivedAttribute(): bool
    {
        return $this->status === ProcurementOrderStatus::RECEIVED;
    }

    public function getPendingItemsCountAttribute(): int
    {
        return $this->items()->where('status', '!=', 'received')->count();
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->expected_delivery_date &&
            $this->expected_delivery_date->isPast() &&
            !in_array($this->status, [
                ProcurementOrderStatus::RECEIVED,
                ProcurementOrderStatus::CLOSED,
                ProcurementOrderStatus::CANCELLED,
            ], true);
    }

    // Business Logic

    public function submit(): void
    {
        if ($this->status !== ProcurementOrderStatus::DRAFT) {
            throw new \LogicException('Only draft procurement orders can be submitted.');
        }

        if ($this->items()->doesntExist()) {
            throw new \LogicException('A procurement order must contain at least one item.');
        }

        $this->update(['status' => ProcurementOrderStatus::SUBMITTED]);
    }

    public function approve(User $approver): void
    {
        if ($this->status !== ProcurementOrderStatus::SUBMITTED) {
            throw new \LogicException('Only submitted procurement orders can be approved.');
        }

        $history = $this->approval_history ?? [];
        $history['approved_' . now()->format('YmdHis')] = "Approved by {$approver->name} ({$approver->id})";

        $this->update([
            'status' => ProcurementOrderStatus::APPROVED,
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'approval_history' => $history,
        ]);
    }

    public function markAsOrdered(): void
    {
        if ($this->status !== ProcurementOrderStatus::APPROVED) {
            throw new \LogicException('Only approved procurement orders can be marked as ordered.');
        }

        $this->update(['status' => ProcurementOrderStatus::ORDERED]);
    }

    /**
     * @throws \Throwable
     */
    public function markAsReceived(?User $receivedBy = null, ?string $notes = null): void
    {
        DB::transaction(function () use ($receivedBy, $notes): void {
            $this->status = ProcurementOrderStatus::RECEIVED;
            $this->actual_delivery_date = now();
            $this->saveQuietly();

            foreach ($this->items as $item) {
                if ($item->status !== 'received') {
                    $item->update(['status' => 'received']);
                    // Inventory sync can be triggered via events/listeners
                }
            }
        });
    }
}
