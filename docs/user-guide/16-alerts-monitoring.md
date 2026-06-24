# Alerts & Monitoring

Centralized alert management for all system-generated warnings and notifications.

---

## Navigation

**System → Alerts**

---

## Alert Types (Auto-Generated)

| Type | Source | Typical Severity |
|------|--------|------------------|
| `low_stock` | InventoryStock below reorder | High / Critical |
| `sla_breach` | Work Order SLA missed | High / Critical |
| `warranty_expiry` | Warranty ending in 30/60/90 days | Medium |
| `maintenance_due` | Asset maintenance overdue | Medium |
| `license_low_seats` | < 5 seats available | High |
| `asset_status_change` | Critical asset status change | Info / Medium |

---

## Alert Severities (5)

| Severity | Color | Response Target | Escalation |
|----------|-------|-----------------|------------|
| `critical` | danger | Immediate | Page/Call |
| `high` | warning | 1 hour | SMS/Call |
| `medium` | info | 4 hours | Email |
| `low` | success | 24 hours | Email |
| `info` | secondary | Informational | None |

---

## Alert Status Workflow

```
active → acknowledged → resolved
              ↘ dismissed
```

| Status | Description | Who | Actions |
|--------|-------------|-----|---------|
| `active` | New, unaddressed | Anyone | Acknowledge, Resolve, Dismiss |
| `acknowledged` | Seen, investigating | Assignee | Resolve, Dismiss |
| `resolved` | Root cause fixed | Assignee | — |
| `dismissed` | Intentionally ignored | Anyone | — |

---

## Alert List View

Columns:
- **Title**, **Type** (badge), **Severity** (badge), **Status** (badge), **Asset**, **Triggered**, **Acknowledged By**, **Resolved By**, **Actions**

### Status Badges
- `active` — Red pulse animation
- `acknowledged` — Blue
- `resolved` — Green
- `dismissed` — Gray

### Filters
- Type, Severity, Status
- Asset, Acknowledged By, Resolved By
- Date Range (triggered, acknowledged, resolved)
- My Alerts (assigned to me)

---

## Alert Actions

### Acknowledge
1. Click **Acknowledge** on `active` alert
2. `status` → `acknowledged`
3. `acknowledged_by` = current user
4. `acknowledged_at` = now()
5. Stops escalation timer

### Resolve
1. Click **Resolve** on `acknowledged` alert
2. `status` → `resolved`
3. `resolved_by` = current user
4. `resolved_at` = now()
5. **Required**: Resolution notes (modal)

### Dismiss
1. Click **Dismiss** on `active` or `acknowledged`
2. `status` → `dismissed`
3. **Required**: Dismissal reason (modal)
4. No resolution recorded

### Bulk Actions
- Select multiple → **Bulk Acknowledge** / **Bulk Resolve** / **Bulk Dismiss**
- Applies same notes to all (optional)

---

## Alert Detail View

Tabs:
| Tab | Contents |
|-----|----------|
| **Details** | Full message, asset link, trigger data |
| **Timeline** | Status changes with user, timestamp |
| **Related** | Linked asset, work order, warranty, etc. |

### Alert Data (JSON)
```json
{
  "asset_id": "uuid",
  "asset_name": "SRV-001",
  "threshold": 5,
  "current_value": 2,
  "warehouse": "HQ Main"
}
```

---

## Notification Channels

| Channel | Configuration | Use Case |
|---------|---------------|----------|
| **Database** | Always on | In-app bell icon |
| **Email** | Admin config | Async, record-keeping |
| **Slack** | Webhook URL | Real-time team visibility |

### Channel Config
**Admin → Settings → Notifications:**
- Enable/disable per channel
- Per-severity routing (e.g., critical → Slack + Email)
- Per-type routing (e.g., low_stock → Email only)
- Quiet hours (suppress non-critical)

---

## Dashboard Widgets

### Active Alerts Widget
- Shows: Critical + High `active` alerts
- Click → Alerts list filtered
- Auto-refreshes (15s polling)

### SLA Performance Widget
- % SLA met by priority
- Breach count trend

---

## Alert Lifecycle Events

| Event | Listener | Action |
|-------|----------|--------|
| `ReorderPointReached` | `SendLowStockAlert` | Creates low_stock alert |
| `SlaBreached` | `SendSlaBreachNotification` | Creates sla_breach alert |
| `WarrantyExpired` | `NotifyWarrantyExpired` | Creates warranty_expiry alert |
| `MaintenanceDue` | `NotifyMaintenanceDue` | Creates maintenance_due alert |
| `LicenseLowSeats` | `NotifyLicenseLowSeats` | Creates license_low_seats alert |

---

## Managing Alert Rules

> **Note**: Alert rules are code-defined in `AlertService` and event listeners. To modify:
> 1. Thresholds → Config/Service constants
> 2. New alert types → New Event + Listener + AlertService method
> 3. Severity mapping → `AlertService::create()`

---

## Reporting

### Alert Volume
- By type, severity, status
- Daily/weekly/monthly trends
- Peak hours

### Response Metrics
- **MTTA**: Mean Time to Acknowledge
- **MTTR**: Mean Time to Resolve
- By severity, type, team

### Top Alerting Assets
- Assets with most alerts
- Recurring issues

---

## Best Practices

| Practice | Reason |
|----------|--------|
| Acknowledge within SLA | Stops escalation, shows ownership |
| Resolve with notes | Knowledge base for recurring issues |
| Don't dismiss without reason | Audit trail |
| Review dismissed weekly | Catch false positives |
| Tune thresholds quarterly | Reduce alert fatigue |

---

## Related Resources

| Resource | Link |
|----------|------|
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Work Orders | [12-work-orders.md](12-work-orders.md) |
| Warranties | [14-warranties.md](14-warranties.md) |
| Maintenance | [13-maintenance.md](13-maintenance.md) |
| Software Licenses | [15-software-licenses.md](15-software-licenses.md) |

---

[SCREENSHOT: Alerts list with severity/status badges]
[SCREENSHOT: Acknowledge/Resolve/Dismiss modals]
[SCREENSHOT: Alert Detail - Timeline tab]
[SCREENSHOT: Active Alerts Widget]
[SCREENSHOT: Notification channel config]