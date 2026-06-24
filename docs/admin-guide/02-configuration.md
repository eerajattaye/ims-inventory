# Panel Configuration

Customizing the Filament admin panel appearance, navigation, and behavior.

---

## AdminPanelProvider

Main configuration in `app/Providers/Filament/AdminPanelProvider.php`.

### Basic Settings

```php
->id('admin')
->path('admin')
->viteTheme('resources/css/filament/admin/theme.css')
->login()
->colors([
    'primary' => Color::Blue,
    'purple' => Color::Purple[500],
])
->brandLogo(fn() => asset('assets/logo.png'))
->brandLogoHeight('4rem')
->sidebarWidth('17rem')
->maxContentWidth('full')
```

### Navigation Groups

```php
->navigationGroups([
    NavigationGroup::make()->label('Asset Management'),
    NavigationGroup::make()->label('Software & Licenses'),
    NavigationGroup::make()->label('Operation'),
    NavigationGroup::make()->label('Inventory Management'),
    NavigationGroup::make()->label('System'),
])
```

### Customizing Group Order

```php
->navigationGroups([
    NavigationGroup::make()->label('Asset Management')->icon('heroicon-o-cube')->collapsed(false),
    NavigationGroup::make()->label('Software & Licenses')->icon('heroicon-o-key')->collapsed(true),
    // ...
])
```

---

## Theme Customization

### CSS Variables

Edit `resources/css/filament/admin/theme.css`:

```css
:root {
    --primary-500: #3b82f6;
    --primary-600: #2563eb;
    --danger-500: #ef4444;
    --success-500: #22c55e;
    --warning-500: #f59e0b;
}
```

### Dark Mode

```css
.dark {
    --primary-500: #60a5fa;
    --primary-600: #3b82f6;
}
```

### Build Theme

```bash
npm run build
```

---

## Resource Discovery

```php
->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
```

### Manual Registration (Alternative)

```php
->resources([
    AssetResource::class,
    WorkOrderResource::class,
    // ...
])
```

---

## Widgets Registration

```php
->widgets([
    AccountWidget::class,
    FilamentInfoWidget::class,
    AssetStatusOverview::class,
    LowStockWidget::class,
    UpcomingMaintenanceWidget::class,
    ActiveAlertsWidget::class,
    SlaPerformanceWidget::class,
])
```

### Widget Configuration

```php
// In widget class
protected static ?int $sort = 1;
protected int | string | array $columnSpan = 'full';
```

---

## Plugins

```php
->plugins([
    \AzGasim\FilamentUnsavedChangesModal\FilamentUnsavedChangesModalPlugin::make(),
    // Add more plugins
])
```

### Popular Plugins

| Plugin | Purpose |
|--------|---------|
| `filament-activitylog` | Activity logging |
| `filament-logger` | Admin action logging |
| `filament-unsaved-changes-modal` | Prevent accidental navigation |
| `filament-excel` | Excel import/export |
| `filament-impersonate` | User impersonation |

---

## Middleware

```php
->middleware([
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    AuthenticateSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class,
    SubstituteBindings::class,
    DisableBladeIconComponents::class,
    DispatchServingFilamentEvent::class,
])
->authMiddleware([
    Authenticate::class,
])
```

### Custom Middleware

```php
->middleware([
    \App\Http\Middleware\CustomMiddleware::class,
])
```

---

## Database Notifications

```php
->databaseNotifications()
->databaseNotificationsPolling('15s')
```

### Configuration

```php
// config/notifications.php
'polling_interval' => 15000, // 15 seconds
```

---

## Unsaved Changes Alerts

```php
->unsavedChangesAlerts()
```

Shows confirmation modal when navigating away from dirty forms.

---

## Custom Pages

```php
->pages([
    Dashboard::class,
    // Custom pages
    \App\Filament\Pages\Reports\AssetReport::class,
])
```

---

## Navigation Badges

```php
// In Resource
protected static function getNavigationBadge(): ?string
{
    return static::getModel()::where('status', 'active')->count();
}

protected static function getNavigationBadgeColor(): string|array|null
{
    return 'success';
}
```

---

## Custom Menu Items

```php
// In AdminPanelProvider
use Filament\Navigation\MenuItem;

->navigationItems([
    MenuItem::make()
        ->label('External Link')
        ->url('https://example.com')
        ->icon('heroicon-o-external-link')
        ->isExternal(),
])
```

---

## User Menu Customization

```php
// In UserResource or custom provider
use Filament\Navigation\UserMenuItem;

public static function getUserMenuItems(): array
{
    return [
        UserMenuItem::make()
            ->label('Profile')
            ->icon('heroicon-o-user-circle')
            ->url(fn() => url('/admin/profile')),
        
        UserMenuItem::make()
            ->label('Settings')
            ->icon('heroicon-o-cog-6-tooth')
            ->url(fn() => url('/admin/settings')),
    ];
}
```

---

## RTL Support

```php
->rtl(true) // For Arabic/Hebrew
```

---

## Testing Configuration

```bash
# Run tests
composer run test

# With coverage
composer run test -- --coverage
```

---

## Performance Tuning

### Caching
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Database
```sql
-- Add indexes for common filters
CREATE INDEX idx_assets_status ON assets(status);
CREATE INDEX idx_assets_location ON assets(location_id);
CREATE INDEX idx_inventory_stock_warehouse_type ON inventory_stock(warehouse_id, asset_type_id);
```

---

## Related Resources

| Resource | Link |
|----------|------|
| Installation | [01-installation.md](01-installation.md) |
| User Roles | [03-user-roles.md](03-user-roles.md) |
| Scheduled Jobs | [04-scheduled-jobs.md](04-scheduled-jobs.md) |

---

[SCREENSHOT: Navigation groups in sidebar]
[SCREENSHOT: Custom theme colors]
[SCREENSHOT: Widget arrangement on dashboard]