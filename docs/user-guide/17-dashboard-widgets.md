# Dashboard Widgets

The IMS dashboard provides at-a-glance operational metrics via five built-in widgets.

---

## Dashboard Layout

Widgets appear in configured sort order (1–5). Each widget can be:
- **Collapsed/Expanded** — Click header
- **Refreshed** — Click refresh icon
- **Clicked** — Drills down to full resource list

---

## 1. Asset Status Overview (Sort: 1)

**Type**: StatsOverviewWidget

| Stat | Query | Color |
|------|-------|-------|
| Total Assets | `Asset::count()` | primary |
| In Use | `Asset::where('status', 'in_use')->count()` | success |
| Under Maintenance | `Asset::where('status', 'under_maintenance')->count()` | warning |
| Retired | `Asset::where('status', 'retired')->count()` | danger |

**Click Action**: Each stat → **Assets** list with corresponding filter

---

## 2. Low Stock Widget (Sort: 3)

**Type**: TableWidget

**Query**: `InventoryStock::whereRaw('quantity_on_hand <= reorder_point')`

| Column | Description |
|--------|-------------|
| Asset Type | Name from AssetType |
| Warehouse | Warehouse name |
| On Hand | `quantity_on_hand` |
| Reorder Point | Configured threshold |
| Available | `quantity_available` (color: danger ≤0, warning >0) |

**Sort**: Available ascending (worst first)

**Click Row**: → **Stock** list filtered to that warehouse + asset type

---

## 3. Upcoming Maintenance Widget (Sort: 4)

**Type**: TableWidget (full width)

**Query**: Assets with `next_maintenance_date ≤ today + 7 days`

| Column | Description |
|--------|-------------|
| Asset Tag | Asset identifier |
| Name | Asset name |
| Due Date | `next_maintenance_date` |
| Days Left | Calculated (color: danger ≤0, warning ≤3, success >3) |

**Heading**: "Upcoming Maintenance (Next 7 days)"

**Click Row**: → **Asset View** for that asset

---

## 4. Active Alerts Widget (Sort: 2)

**Type**: TableWidget (or custom)

Shows: `Alert::whereIn('severity', ['critical', 'high'])->where('status', 'active')`

| Column | Description |
|--------|-------------|
| Title | Alert title |
| Severity | Badge (critical/high) |
| Asset | Linked asset |
| Triggered | Time ago |

**Click Row**: → **Alert View** for that alert

**Auto-refresh**: 15-second polling via Filament database notifications

---

## 5. SLA Performance Widget (Sort: 5)

**Type**: TableWidget (or ChartWidget if implemented)

Shows SLA compliance metrics:

| Metric | Description |
|--------|-------------|
| Overall Compliance | % Work Orders within SLA |
| By Priority | P1–P4 compliance rates |
| Breaches (7d) | Count of SLA breaches last 7 days |
| Avg Response | Mean time to first response |
| Avg Resolution | Mean time to resolution |

**Click**: → **Work Orders** list with SLA filters

---

## Customizing Widgets

### Reorder
**Admin → Panel Config → Widgets** → Drag to reorder sort values

### Hide/Show
**Admin → Panel Config → Widgets** → Toggle visibility per role

### Custom Widgets
Create in `app/Filament/Widgets/`:
```php
class CustomWidget extends Widget {
    protected static ?int $sort = 6;
    // ...
}
```
Register in `AdminPanelProvider::widgets()`

---

## Widget Data Sources

| Widget | Models | Refresh |
|--------|--------|---------|
| Asset Status | Asset | On page load |
| Low Stock | InventoryStock | On page load |
| Upcoming Maintenance | Asset | On page load |
| Active Alerts | Alert | 15s polling |
| SLA Performance | WorkOrder | On page load |

---

## Mobile Responsiveness

- **StatsOverview**: Stacks vertically on mobile
- **TableWidget**: Horizontal scroll, priority columns visible
- **Full-width**: Upcoming Maintenance spans full width

---

## Troubleshooting

| Issue | Cause | Fix |
|-------|-------|-----|
| Widget shows 0 | No data / query issue | Check model counts, scopes |
| Alerts not updating | Queue worker down | Restart `php artisan queue:work` |
| Maintenance dates wrong | Asset `next_maintenance_date` null | Run maintenance completion |
| SLA metrics off | SLA Definitions missing | Configure in System → SLA Definitions |

---

## Related Resources

| Resource | Link |
|----------|------|
| Assets | [03-asset-management.md](03-asset-management.md) |
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Maintenance | [13-maintenance.md](13-maintenance.md) |
| Alerts | [16-alerts-monitoring.md](16-alerts-monitoring.md) |
| Work Orders | [12-work-orders.md](12-work-orders.md) |

---

[SCREENSHOT: Full dashboard with all 5 widgets]
[SCREENSHOT: Low Stock Widget - table view]
[SCREENSHOT: Upcoming Maintenance Widget - color coded days]
[SCREENSHOT: Active Alerts Widget]
[SCREENSHOT: SLA Performance Widget]