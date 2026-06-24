# User Roles & Permissions

Managing user access through the UserType enum and Filament's authorization.

---

## User Types (4)

| Type | Color | Description | Default Permissions |
|------|-------|-------------|---------------------|
| `admin` | danger | Full system access | All resources, user management, settings |
| `manager` | warning | Operational management | Resources, approvals, reports, no user mgmt |
| `technician` | info | Field operations | Assigned WOs, asset updates, inventory actions |
| `viewer` | gray | Read-only | View all, export, no modifications |

---

## Creating Users

**System → Users → Create User**

| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | Display name |
| Email | Yes | Login & notifications |
| Password | On create | Auto-generate option |
| Type | Yes | From 4 types |
| Department | No | For routing |
| Location | No | Default location |
| Active | Yes | Toggle access |

---

## Permission Model

### Resource-Level Permissions

Filament uses policies. Define in `app/Policies/` or inline:

```php
// In Resource
public static function canViewAny(): bool
{
    return auth()->user()->type !== 'viewer'; // viewers CAN view
}

public static function canCreate(): bool
{
    return in_array(auth()->user()->type, ['admin', 'manager']);
}

public static function canEdit($record): bool
{
    return in_array(auth()->user()->type, ['admin', 'manager']);
}

public static function canDelete($record): bool
{
    return auth()->user()->type === 'admin';
}
```

### Action-Level Permissions

```php
// In Resource Action
protected function getHeaderActions(): array
{
    return [
        Action::make('approve')
            ->visible(fn($record) => auth()->user()->type === 'manager'),
    ];
}
```

---

## Role-Based Navigation

### Hiding Resources

```php
// In Resource
public static function shouldRegisterNavigation(): bool
{
    return in_array(auth()->user()->type, ['admin', 'manager', 'technician']);
}
```

### Conditional Menu Items

```php
// In AdminPanelProvider
->navigationItems([
    MenuItem::make()
        ->label('Admin Settings')
        ->visible(fn() => auth()->user()->type === 'admin')
        ->url('/admin/settings'),
])
```

---

## Field-Level Visibility

```php
// In Form/Schema
TextInput::make('cost')
    ->visible(fn() => auth()->user()->type === 'admin')
    ->label('Purchase Cost'),
```

---

## Widget Visibility

```php
// In Widget
public static function canView(): bool
{
    return in_array(auth()->user()->type, ['admin', 'manager']);
}
```

---

## Default User Seeding

```php
// database/seeders/UserSeeder.php
User::create([
    'name' => 'Admin User',
    'email' => 'admin@company.com',
    'password' => Hash::make('password'),
    'type' => 'admin',
    'email_verified_at' => now(),
]);
```

---

## Impersonation (Admin Only)

```php
// Requires filament-impersonate plugin
->plugins([
    \JoelButcher\FilamentImpersonate\FilamentImpersonatePlugin::make(),
])
```

Usage: User list → **Impersonate** action

---

## Two-Factor Authentication

```php
// In User model
use Laravel\Fortify\TwoFactorAuthentication;

$user->enableTwoFactorAuthentication();
$user->disableTwoFactorAuthentication();
```

---

## Session Management

| Setting | Config |
|---------|--------|
| Lifetime | `config/session.php` → `lifetime` |
| Secure | `config/session.php` → `secure` |
| SameSite | `config/session.php` → `same_site` |

---

## Audit Trail per User

All actions logged via:
- `HasAuditLog` trait on models
- Filament Logger plugin
- `AuditLog` resource (read-only)

---

## Best Practices

| Practice | Reason |
|----------|--------|
| One admin account per person | Accountability |
| Use `manager` for team leads | Approval authority |
| `technician` for field staff | Limited to assigned work |
| `viewer` for auditors/management | Read-only compliance |
| Deactivate (not delete) leavers | Preserves audit trail |

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| User sees resources they shouldn't | Check `shouldRegisterNavigation` and policies |
| Action not visible | Check `visible()` closure on action |
| Can't edit but should | Check `canEdit` policy, asset assignment status |
| 403 on valid action | Verify middleware, policy registration |

---

## Related Resources

| Resource | Link |
|----------|------|
| Installation | [01-installation.md](01-installation.md) |
| Configuration | [02-configuration.md](02-configuration.md) |
| Users Management | [18-administration.md#users](../user-guide/18-administration.md#users) |

---

[SCREENSHOT: User list with type badges]
[SCREENSHOT: Create User form with type selection]
[SCREENSHOT: Impersonate action in user list]