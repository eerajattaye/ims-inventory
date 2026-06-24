# Security & Compliance

Security hardening, audit trails, and compliance considerations for IMS.

---

## Authentication

### Laravel Built-in
- Password hashing: bcrypt (configurable)
- Remember token rotation
- Email verification required
- Password confirmation for sensitive actions

### Two-Factor Authentication
```php
// Enable per user
$user->enableTwoFactorAuthentication();

// Recovery codes generated
$user->two_factor_recovery_codes; // JSON array
```

### Session Security
```php
// config/session.php
'secure' => env('SESSION_SECURE_COOKIE', true),
'http_only' => true,
'same_site' => 'lax',
'lifetime' => 120, // minutes
```

---

## Authorization

### Filament Policies
```php
// Resource policies
public static function canViewAny(): bool { ... }
public static function canCreate(): bool { ... }
public static function canEdit($record): bool { ... }
public static function canDelete($record): bool { ... }
```

### Action-Level
```php
Action::make('delete')
    ->visible(fn($record) => auth()->user()->type === 'admin')
    ->requiresConfirmation()
```

---

## Audit Trail

### Model-Level (HasAuditLog)
```php
// Automatically tracks on models using trait
use App\Traits\HasAuditLog;

class Asset extends BaseModel {
    use HasAuditLog;
}
```

Records: `created`, `updated`, `deleted` with user, IP, user-agent.

### Asset Lifecycle Events
Business-focused events: status changes, assignments, transfers.

### Filament Activity Log
Admin panel actions: login, resource CRUD, exports.

---

## Data Protection

### Encryption at Rest
```env
# .env
APP_KEY=base64:...  # Used for encrypted casts

# Database encrypted columns
$table->text('sensitive_data')->encrypted();
```

### Encryption in Transit
- TLS 1.2+ enforced (nginx config)
- Database SSL: `DB_SSL_MODE=verify-full`
- Redis TLS: `REDIS_CLIENT=predis`, `REDIS_SCHEME=tls`

---

## Input Validation

### Form Requests
```php
// All Filament forms use validation
TextInput::make('email')
    ->email()
    ->unique(ignoreRecord: true)
    ->maxLength(255),
```

### Mass Assignment Protection
```php
// Models use $guarded = [] with explicit $fillable
// Or $guarded = ['id', 'created_at', 'updated_at']
```

---

## SQL Injection Prevention

- Eloquent ORM (parameter binding)
- No raw queries in user-facing code
- Scopes for common queries

---

## XSS Prevention

- Blade auto-escapes `{{ }}`
- Filament components sanitize
- `Htmlable` only for trusted content

---

## CSRF Protection

- All forms include `_token`
- AJAX requests include `X-CSRF-TOKEN`
- Filament handles automatically

---

## Rate Limiting

```php
// config/rate-limiter.php
'login' => [
    'max' => 5,
    'decay' => 60, // per minute
],
'api' => [
    'max' => 60,
    'decay' => 60,
],
```

---

## File Upload Security

### MediaLibrary Configuration
```php
// config/media-library.php
'max_file_size' => 10 * 1024 * 1024, // 10MB
'allowed_mime_types' => [
    'image/jpeg',
    'image/png',
    'application/pdf',
    'application/msword',
],
```

### Validation
```php
FileUpload::make('attachment')
    ->acceptedFileTypes(['application/pdf', 'image/*'])
    ->maxSize(10240) // KB
```

---

## Secrets Management

### Environment Variables
```env
# Never commit .env
APP_KEY=...
DB_PASSWORD=...
MAIL_PASSWORD=...
SLACK_WEBHOOK_URL=...
AWS_SECRET_ACCESS_KEY=...
```

### Rotation
- Rotate `APP_KEY` annually: `php artisan key:generate`
- Rotate DB passwords quarterly
- Rotate API keys per provider schedule

---

## Compliance Considerations

### Data Retention
| Data Type     | Retention | Basis           |
|---------------|-----------|-----------------|
| Audit Logs    | 7 years   | SOX, audit      |
| Notifications | 90 days   | Operational     |
| Asset History | Permanent | Asset lifecycle |
| User Sessions | 30 days   | Security        |

### Access Control
- Principle of least privilege
- Role-based access (UserType)
- Regular access reviews (quarterly)

### Incident Response
1. Detect → Alert (critical)
2. Contain → Disable user, isolate asset
3. Investigate → Audit logs, lifecycle events
4. Recover → Restore, verify
5. Postmortem → Document, improve

---

## Vulnerability Management

### Dependency Scanning
```bash
# Composer audit
composer audit

# NPM audit
npm audit
npm audit fix
```

### Updates
- Laravel: Monthly security patches
- Filament: Patch releases
- PHP: Active version only

---

## Penetration Testing

### Annual
- External penetration test
- Internal vulnerability scan
- Remediation within 30 days

### Tools
- OWASP ZAP
- Burp Suite
- Laravel-specific: `laravel-security-audit`

---

## Security Headers (Nginx)

```nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;" always;
```

---

## Related Resources

| Resource          | Link                                           |
|-------------------|------------------------------------------------|
| Installation      | [01-installation.md](01-installation.md)       |
| User Roles        | [03-user-roles.md](03-user-roles.md)           |
| Backup & Recovery | [06-backup-recovery.md](06-backup-recovery.md) |

---

[SCREENSHOT: Audit log view]
[SCREENSHOT: Security headers test result]
