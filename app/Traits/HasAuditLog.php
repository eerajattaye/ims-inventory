<?php

namespace App\Traits;

use App\Models\V1\AuditLog;
use Illuminate\Support\Facades\Auth;

trait HasAuditLog
{
    public static function bootHasAuditLog(): void
    {
        static::created(function ($model): void {
            $model->logAudit('created', null, $model->getAttributes());
        });

        static::updated(function ($model): void {
            $changes = $model->getChanges();
            $original = $model->getOriginal();

            // Only keep fields that actually changed (ignore timestamps if you want)
            $oldValues = [];
            $newValues = [];
            foreach ($changes as $field => $newValue) {
                $oldValues[$field] = $original[$field] ?? null;
                $newValues[$field] = $newValue;
            }

            if (empty($oldValues)) {
                return;
            }

            $model->logAudit('updated', $oldValues, $newValues);
        });

        static::deleted(function ($model): void {
            $model->logAudit('deleted', $model->getOriginal(), null);
        });
    }

    public function logAudit(string $action, ?array $old = null, ?array $new = null): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name,
            'user_email' => Auth::user()?->email,
            'action' => $action,
            'auditable_type' => get_class($this),
            'auditable_id' => $this->id,
            'old_values' => $old,
            'new_values' => $new,
            'changed_fields' => $new ? array_keys($new) : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'request_id' => request()->header('X-Request-Id'),
            'description' => "{$action} on " . class_basename($this),
        ]);
    }
}
