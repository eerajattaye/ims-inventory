# Work Orders

Work Orders manage maintenance, installation, decommission, and upgrade tasks with SLA tracking and technician assignment.

---

## Navigation

**Operation → Work Orders**

---

## Work Order Types (4)

| Type | Description | Typical Use |
|------|-------------|-------------|
| `maintenance` | Preventive/corrective maintenance | Scheduled or reactive repairs |
| `installation` | New asset deployment | Rack & stack, configuration |
| `decommission` | Asset removal | Retirement, disposal prep |
| `upgrade` | System upgrades | Firmware, hardware, capacity |

---

## Priority Matrix (P1–P4)

| Priority | Impact | Urgency | Response SLA | Resolution SLA | Color |
|----------|--------|---------|--------------|----------------|-------|
| `P1` | Critical | High | 15 min | 2 hours | danger |
| `P2` | High | High | 1 hour | 8 hours | warning |
| `P3` | Medium | Medium | 4 hours | 24 hours | info |
| `P4` | Low | Low | 8 hours | 72 hours | success |

> SLA definitions configured in **System → SLA Definitions**.

---

## Status Workflow

```
draft → submitted → approved → in_progress → on_hold → completed → closed
                    ↘ cancelled
```

| Status | Description | Actions |
|--------|-------------|---------|
| `draft` | Being created | Edit, Submit |
| `submitted` | Awaiting approval | Approve, Cancel |
| `approved` | Ready to start | Start Work, Cancel |
| `in_progress` | Active work | Add Tasks, Complete, Hold |
| `on_hold` | Paused | Resume, Cancel |
| `completed` | Work done | Close, Reopen |
| `closed` | Archived | View only |
| `cancelled` | Cancelled | View only |

---

## Creating a Work Order

**Click "Create Work Order" → Fill:**

### Header
| Field | Required | Notes |
|-------|----------|-------|
| Title | Yes | Brief description |
| Type | Yes | Maintenance, Installation, etc. |
| Priority | Yes | P1–P4 |
| Asset | No | Optional (facility issues) |
| Location | No | If no asset |
| Requested By | Auto | Current user |
| Assigned To | No | Technician (User) |
| Department | No | For routing |
| SLA Definition | Auto | Based on priority/type |
| Description | Yes | Detailed scope |

### Tasks (Add Multiple)
| Field | Required | Notes |
|-------|----------|-------|
| Title | Yes | Task description |
| Order | Auto | Sequence number |
| Estimated Hours | No | For planning |
| Assigned To | No | Specific technician |

---

## Work Order List View

Columns:
- **Title**, **Type** (badge), **Priority** (badge), **Status** (badge), **Asset**, **Assigned To**, **SLA Status** (met/breached), **Due Date**, **Created**, **Actions**

### SLA Status Indicators
- `success` — Within SLA
- `warning` — Approaching breach
- `danger` — Breached

### Filters
- Type, Status, Priority
- Assigned To, Asset, Location
- SLA Status (met, breached, at risk)
- Date Range (created, due, completed)

---

## Working on a Work Order

### Start Work
**Status: `approved` → `in_progress`**
1. Click **Start Work**
2. Actual start time recorded
3. SLA clock starts (response SLA)

### Complete Tasks
**From View/Edit → Tasks section:**
1. Click task → **Mark Complete**
2. Enter actual hours
3. Optional: Notes, findings
4. Task status → `completed`

### Add Findings/Parts
- **Parts Used** — Link to InventoryStock, auto-issues
- **Findings** — Free text for observations
- **Photos** — Attach via MediaLibrary

### Place On Hold
**Status: `in_progress` → `on_hold`**
1. Click **Hold**
2. Required: Reason
3. SLA pauses (configurable)

### Resume
**Status: `on_hold` → `in_progress`**
1. Click **Resume**
2. SLA resumes

---

## Completing a Work Order

**Status: `in_progress` → `completed`**

1. Click **Complete**
2. Required: Completion notes, resolution summary
3. **Auto-actions on complete:**
   - If type = `maintenance` → Creates **MaintenanceRecord**
   - If asset assigned via WO → **Returns asset** (assignment ended)
   - SLA resolution time recorded
   - **WorkOrderCompleted** event dispatched
4. Status → `completed`

### Close
**Status: `completed` → `closed`**
- Click **Close** → Archives work order
- No further edits

---

## SLA Monitoring

### Automatic Checks
- **Job**: `MonitorSlaBreaches` (every 15 minutes)
- Checks: Response SLA, Resolution SLA
- On breach → Creates **Alert** (`severity: high`, `type: sla_breach`)
- Dispatches **SlaBreached** event
- Notifications: Assigned tech, manager, admins

### SLA Status in List
| Indicator | Meaning |
|-----------|---------|
| Green check | Within SLA |
| Yellow clock | < 25% time remaining |
| Red alert | Breached |

---

## Work Order → Maintenance Record

Auto-created on completion of `maintenance` type:

| MaintenanceRecord Field | Source |
|-------------------------|--------|
| Asset | WO Asset |
| Type | `corrective` or `preventive` |
| Status | `completed` |
| Performed By | WO Assigned To |
| Started At | WO Actual Start |
| Completed At | WO Completed At |
| Description | WO Completion Notes |
| Parts | WO Parts Used |
| Work Order | Link to WO |

---

## Reporting

### Technician Workload
- Open WOs by assignee
- Hours logged vs. estimated
- Completion rate

### SLA Compliance
- % met vs. breached by priority
- Average response/resolution time
- Trend over time

### Asset Maintenance History
- All WOs for an asset
- Recurring issues
- MTBF (Mean Time Between Failures)

---

## Bulk Operations

| Action | Use Case |
|--------|----------|
| Bulk Assign | Distribute to team |
| Bulk Start | Shift start |
| Export | Compliance reports |

---

## Related Resources

| Resource | Link |
|----------|------|
| Maintenance Records | [13-maintenance.md](13-maintenance.md) |
| Assets | [03-asset-management.md](03-asset-management.md) |
| SLA Definitions | System → SLA Definitions |
| Alerts | [16-alerts-monitoring.md](16-alerts-monitoring.md) |

---

[SCREENSHOT: Work Order list with priority/SLA badges]
[SCREENSHOT: Create Work Order form - Header]
[SCREENSHOT: Create Work Order form - Tasks]
[SCREENSHOT: Work Order View - Start Work/Complete actions]
[SCREENSHOT: Task completion modal]
[SCREENSHOT: SLA breach alert]