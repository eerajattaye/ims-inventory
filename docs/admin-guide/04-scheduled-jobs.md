# Scheduled Jobs

Background jobs and cron configuration for automated system maintenance.

---

## Cron Setup

### Required Crontab Entry

```bash
# Run as www-data or application user
* * * * * cd /path/to/ims && php artisan schedule:run >> /dev/null 2>&1
```

### Verify Cron Running

```bash
# Check crontab
crontab -l

# Test scheduler
php artisan schedule:run --verbose

# List scheduled commands
php artisan schedule:list
```

---

## Scheduled Jobs (Defined in `app/Console/Kernel.php`)

| Job | Class | Schedule | Purpose |
|-----|-------|----------|---------|
| **Monthly Depreciation** | `ApplyMonthlyDepreciation` | Monthly (1st, 00:00) | Calculate asset depreciation |
| **Daily Warranty Check** | `CheckWarranties` | Daily (02:00) | Expire warranties, create alerts |
| **SLA Breach Monitor** | `MonitorSlaBreaches` | Every 15 minutes | Check WO SLA compliance |
| **Reorder Point Check** | `CheckReorderPoints` | Daily (03:00) | Low stock alerts |
| **Maintenance Due Check** | *(in MaintenanceService)* | Daily (04:00) | Upcoming maintenance alerts |

---

## Job Details

### ApplyMonthlyDepreciation
```php
// App\Jobs\ApplyMonthlyDepreciation
public function handle(): void
{
    DepreciationService::applyMonthly();
}
```
- Processes all assets with `DepreciationSchedule`
- Updates `current_value` attribute
- Creates `AssetLifecycleEvent` for significant changes

### CheckWarranties
```php
// App\Jobs\CheckWarranties
public function handle(): void
{
    WarrantyService::checkExpiring();
}
```
- Finds warranties expiring in 30/60/90 days
- Creates `warranty_expiry` alerts
- Marks expired warranties (`status` → `expired`)

### MonitorSlaBreaches
```php
// App\Jobs\MonitorSlaBreaches
public function handle(): void
{
    SLAMonitorService::checkBreaches();
}
```
- Checks all `in_progress` Work Orders
- Compares elapsed vs. SLA definition
- Creates `sla_breach` alerts
- Dispatches `SlaBreached` event

### CheckReorderPoints
```php
// App\Jobs\CheckReorderPoints
public function handle(): void
{
    InventoryService::checkReorderPoints();
}
```
- Scans all `InventoryStock`
- Where `available <= reorder_point`
- Creates `low_stock` alerts

---

## Queue Workers

### Required for Async Jobs

```bash
# Start workers (production: use Supervisor)
php artisan queue:work redis --sleep=3 --tries=3 --max-time=3600

# With specific queues
php artisan queue:work redis --queue=high,default,low --sleep=3
```

### Queue Configuration

```php
// config/queue.php
'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => null,
    ],
],
```

### Job Queues

| Job | Queue | Priority |
|-----|-------|----------|
| Notifications | `notifications` | High |
| SLA Monitoring | `monitoring` | High |
| Depreciation | `maintenance` | Low |
| Reports | `reports` | Low |

---

## Supervisor Configuration (Production)

```ini
# /etc/supervisor/conf.d/ims-queue.conf
[program:ims-queue-high]
command=php /var/www/ims/artisan queue:work redis --queue=high,notifications --sleep=1 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2

[program:ims-queue-default]
command=php /var/www/ims/artisan queue:work redis --queue=default,monitoring --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=3

[program:ims-queue-low]
command=php /var/www/ims/artisan queue:work redis --queue=maintenance,reports --sleep=10 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
```

---

## Monitoring

### Queue Health
```bash
# Check worker status
php artisan queue:monitor

# Failed jobs
php artisan queue:failed

# Retry failed
php artisan queue:retry all

# Clear failed
php artisan queue:flush
```

### Schedule Health
```bash
# Last run times
php artisan schedule:list --show-events

# Run specific
php artisan schedule:run --event="CheckWarranties"
```

---

## Alerting on Failures

### Failed Job Notification
```php
// App\Providers\AppServiceProvider
Queue::failing(function (JobFailed $event) {
    Notification::route('slack', config('slack.webhook'))
        ->notify(new JobFailedNotification($event));
});
```

### Schedule Heartbeat
```php
// In Kernel.php
$schedule->call(function () {
    Cache::put('scheduler_heartbeat', now(), 65);
})->everyMinute()->name('scheduler_heartbeat');
```

---

## Troubleshooting

| Issue | Diagnosis | Fix |
|-------|-----------|-----|
| Jobs not running | Cron not executing | Check crontab, user permissions |
| Jobs running but not processing | Queue worker down | Start/restart Supervisor |
| Duplicate jobs | Multiple cron entries | `crontab -l` verify single entry |
| Jobs timing out | `--max-time` too low | Increase or optimize job |
| Memory exhausted | Large dataset | Chunk processing, increase memory |
| SLA breaches not detected | `MonitorSlaBreaches` not running | Check 15-min schedule, queue |

---

## Manual Execution

```bash
# Run any job manually
php artisan app:apply-monthly-depreciation
php artisan app:check-warranties
php artisan app:monitor-sla-breaches
php artisan app:check-reorder-points

# Or via tinker
php artisan tinker
>>> App\Jobs\CheckWarranties::dispatchSync()
```

---

## Related Resources

| Resource | Link |
|----------|------|
| Installation | [01-installation.md](01-installation.md) |
| Notifications | [05-notifications.md](05-notifications.md) |
| Alerts | [../user-guide/16-alerts-monitoring.md](../user-guide/16-alerts-monitoring.md) |

---

[SCREENSHOT: Supervisor status showing queue workers]
[SCREENSHOT: Schedule list output]
[SCREENSHOT: Failed jobs view]