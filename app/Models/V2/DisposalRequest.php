<?php

namespace App\Models\V2;

use App\Enums\V2\DisposalMethod;
use App\Enums\V2\DisposalStatus;
use App\Models\User;
use App\Models\V1\Asset;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DisposalRequest extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'financial_impact' => 'array',
        'approval_chain' => 'array',
        'estimated_salvage_value' => 'decimal:2',
        'actual_realized_value' => 'decimal:2',
        'disposal_cost' => 'decimal:2',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'disposal_method' => DisposalMethod::class,
        'status' => DisposalStatus::class
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === DisposalStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === DisposalStatus::APPROVED;
    }

    public function isCompleted(): bool
    {
        return $this->status === DisposalStatus::COMPLETED;
    }
}
