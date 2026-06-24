<?php

namespace App\Listeners;

use App\Events\V1\AssetStatusChanged;
use App\Models\V1\AuditLog;
use Illuminate\Support\Facades\Auth;

class LogAssetStatusChange
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(AssetStatusChanged $event): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name,
            'user_email' => Auth::user()?->email,
            'action' => 'status_change',
            'auditable_type' => get_class($event->asset),
            'auditable_id' => $event->asset->id,
            'old_values' => ['status' => $event->oldStatus],
            'new_values' => ['status' => $event->newStatus],
            'changed_fields' => ['status'],
            'description' => "Asset status changed from {$event->oldStatus} to {$event->newStatus}",
        ]);
    }
}
