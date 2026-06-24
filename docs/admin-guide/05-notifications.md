# Notifications Configuration

Setting up and managing notification channels: Database, Email, Slack.

---

## Channel Overview

| Channel | Real-time | Persistent | Config Required |
|---------|-----------|------------|-----------------|
| Database | Yes | Yes (in-app) | None |
| Email | No | Yes (inbox) | SMTP config |
| Slack | Yes | Yes (channel) | Webhook URL |

---

## Database Notifications (Built-in)

Always enabled. Appears in **bell icon** (top-right).

### Features
- Real-time polling (15s default)
- Mark as read / Mark all read
- Click to navigate to related resource
- Auto-cleanup (configurable retention)

### Configuration
```php
// AdminPanelProvider
->databaseNotifications()
->databaseNotificationsPolling('15s')
```

### Retention
```php
// config/notifications.php
'retention_days' => 90, // Auto-delete old notifications
```

---

## Email Notifications

### SMTP Configuration (.env)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="IMS"
```

### Supported Providers

| Provider | Host | Port | Encryption |
|----------|------|------|------------|
| Mailgun | smtp.mailgun.org | 587 | tls |
| SendGrid | smtp.sendgrid.net | 587 | tls |
| AWS SES | email-smtp.us-east-1.amazonaws.com | 587 | tls |
| Gmail | smtp.gmail.com | 587 | tls |
| Office 365 | smtp.office365.com | 587 | tls |

### Testing Email

```bash
php artisan tinker
>>> Notification::route('mail', 'test@example.com')
...     ->notify(new \App\Notifications\TestNotification());
```

---

## Slack Notifications

### Webhook Setup

1. Go to Slack App settings → Incoming Webhooks
2. Create webhook for channel (e.g., #ims-alerts)
3. Copy webhook URL

### Configuration (.env)

```env
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXXXXXXXXXX
```

### In Code (NotificationService)

```php
// App\Services\NotificationService
public static function toSlack(array $data): void
{
    $webhook = config('services.slack.webhook_url');
    
    Http::post($webhook, [
        'text' => $data['title'],
        'blocks' => [
            ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => "*{$data['title']}*"]],
            ['type' => 'section', 'fields' => [
                ['type' => 'mrkdwn', 'text' => "*Severity:*\n{$data['severity']}"],
                ['type' => 'mrkdwn', 'text' => "*Asset:*\n{$data['asset']}"],
            ]],
            ['type' => 'section', 'text' => ['type' => 'mrkdwn', 'text' => $data['message']]],
        ],
    ]);
}
```

---

## Notification Routing

### By Severity (configurable)

```php
// App\Services\NotificationService
public static function getChannelsForSeverity(string $severity): array
{
    return match ($severity) {
        'critical' => ['database', 'slack', 'mail'],
        'high'     => ['database', 'slack', 'mail'],
        'medium'   => ['database', 'mail'],
        'low'      => ['database'],
        'info'     => ['database'],
        default    => ['database'],
    };
}
```

### By Alert Type

```php
public static function getChannelsForType(string $type): array
{
    return match ($type) {
        'sla_breach'      => ['database', 'slack', 'mail'],
        'low_stock'       => ['database', 'mail'],
        'warranty_expiry' => ['database', 'mail'],
        'maintenance_due' => ['database'],
        'license_low_seats' => ['database', 'slack'],
        default           => ['database'],
    };
}
```

---

## Quiet Hours

Suppress non-critical notifications during off-hours:

```php
// In NotificationService
public static function shouldSend(string $severity): bool
{
    if (in_array($severity, ['critical', 'high'])) {
        return true; // Always send
    }
    
    $now = now()->setTimezone(config('app.timezone'));
    $quietStart = 22; // 10 PM
    $quietEnd = 7;    // 7 AM
    
    if ($now->hour >= $quietStart || $now->hour < $quietEnd) {
        return false; // Suppress
    }
    
    return true;
}
```

---

## Notification Templates

### Email Template
`resources/views/notifications/alert.blade.php`

```blade
@component('mail::message')
# {{ $title }}

{{ $message }}

@if ($asset)
**Asset:** {{ $asset->name }} ({{ $asset->asset_tag }})
@endif

**Severity:** {{ ucfirst($severity) }}
**Triggered:** {{ $triggered_at->format('Y-m-d H:i') }}

@action('View Alert', url('/admin/alerts/' . $alert->id))

Thanks,<br>
{{ config('app.name') }}
@endcomponent
```

### Slack Block Kit
See [Block Kit Builder](https://app.slack.com/block-kit-builder)

---

## Testing All Channels

```bash
# Test email
php artisan notify:test email test@example.com

# Test Slack
php artisan notify:test slack

# Test database (check bell icon)
php artisan notify:test database
```

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| Emails not sending | Check `.env` SMTP, run `php artisan queue:work` |
| Slack not posting | Verify webhook URL, channel not archived |
| Notifications delayed | Check queue worker, polling interval |
| Duplicate notifications | Check listener registration (avoid double) |

---

## Related Resources

| Resource | Link |
|----------|------|
| Alerts & Monitoring | [../user-guide/16-alerts-monitoring.md](../user-guide/16-alerts-monitoring.md) |
| Scheduled Jobs | [04-scheduled-jobs.md](04-scheduled-jobs.md) |
| Installation | [01-installation.md](01-installation.md) |

---

[SCREENSHOT: Bell icon with notifications]
[SCREENSHOT: Slack alert example]
[SCREENSHOT: Email notification template]