# Asset Lifecycle Events

The lifecycle event system provides a complete audit trail of every status change, phase transition, assignment, and transfer for each asset.

---

## Navigation

- **Asset Management → Asset Lifecycle Events** (all events)
- **Asset View → Lifecycle Events tab** (asset-specific)

---

## Event Types

| Type | Trigger | Description |
|------|---------|-------------|
| `status_change` | Asset status updated | From → To status, auto phase change |
| `phase_change` | Lifecycle phase updated | Manual or auto phase transition |
| `assignment` | Asset assigned | Type, assignee, assigned by |
| `return` | Asset returned | Type, assignee, reason |
| `transfer` | Location transfer completed | From → To location |
| `component_added` | Component created | Component details |
| `component_status_changed` | Component status updated | Component, from → to status |
| `component_removed` | Component removed | Component details |
| `accessory_attached` | Accessory status → attached | Accessory details |
| `accessory_detached` | Accessory status → detached | Accessory details |
| `accessory_lost` | Accessory status → lost | Accessory details |
| `dependency_added` | Dependency created | Depends on, type |
| `dependency_removed` | Dependency deleted | Dependency details |

---

## Lifecycle Events List View

Columns:
- **Asset** (link to asset)
- **Event Type** (badge)
- **From Status/Phase** (if applicable)
- **To Status/Phase** (if applicable)
- **Description**
- **Performed By** (user)
- **Event Date/Time**
- **Work Order** (link if applicable)
- **Actions**: View details

### Filters
- Asset
- Event Type (multi-select)
- Performed By
- Date Range
- Work Order

---

## Asset View → Lifecycle Events Tab

Shows chronological timeline for the specific asset:

```
┌─────────────────────────────────────────────────────────────┐
│ 2026-06-10 14:32  │ status_change  │ in_storage → in_use  │
│                   │ Assignment     │ User: John Doe       │
│                   │ Performed by:  │ Jane Smith           │
├─────────────────────────────────────────────────────────────┤
│ 2026-06-05 09:15  │ status_change  │ received → deployed  │
│                   │ Phase:         │ receipt → deployment │
│                   │ Performed by:  │ System (auto)        │
├─────────────────────────────────────────────────────────────┤
│ 2026-06-01 11:00  │ status_change  │ ordered → received   │
│                   │ Phase:         │ procurement → receipt│
│                   │ Performed by:  │ Warehouse User       │
└─────────────────────────────────────────────────────────────┘
```

### Event Detail Modal
Click any event to see:
- Full event data (JSON)
- Related Work Order (if any)
- Related Approval (if any)
- IP address, User Agent (audit)

---

## Status Change Workflow

### Manual Status Change
1. Asset View → **Change Status**
2. Select new status
3. **Required**: Reason/description
4. Optional: Work Order ID, Approval ID
5. Confirm

### Auto Phase Transition
| Status Change | Auto Phase |
|---------------|------------|
| `ordered` | `procurement` |
| `received` | `receipt` |
| `deployed` | `deployment` |
| `in_use` | `operation` |
| `under_maintenance` | `maintenance` |
| `retired` | `decommission` |
| `disposed` | `disposal` |

> Phase changes create separate `phase_change` events.

---

## Assignment & Return Events

### Assignment Event Data
```json
{
  "assignment_type": "user",
  "assignable_name": "John Doe",
  "assigned_by": "Jane Smith",
  "expected_return_date": "2026-12-31"
}
```

### Return Event Data
```json
{
  "assignment_type": "user",
  "assignable_name": "John Doe",
  "reason": "Project completed",
  "returned_by": "Jane Smith"
}
```

---

## Transfer Events

Created when **AssetTransfer** status → `completed`:

```json
{
  "from_location": "HQ Data Center",
  "to_location": "Regional Office - London",
  "transfer_method": "Internal courier",
  "tracking_number": "TRK-2026-00123"
}
```

---

## Export & Reporting

### Export Options
- **Lifecycle Events Resource** → Bulk Action → Export
- Formats: CSV, Excel
- Includes all visible columns + event_data JSON

### Common Reports
1. **Asset History** — Filter by asset, export full timeline
2. **Status Changes by User** — Filter by performed_by, event_type=status_change
3. **Assignment Audit** — Filter event_type=assignment/return
4. **Transfer Log** — Filter event_type=transfer

---

## Integration with Audit Log

| System | Purpose |
|--------|---------|
| **AssetLifecycleEvent** | Asset-specific business events |
| **AuditLog (HasAuditLog trait)** | Field-level changes on all models |
| **InventoryTransaction** | Stock-level changes |
| **Filament Activity Log** | Admin panel actions |

> Lifecycle events are **business-focused**; AuditLog is **technical/field-level**.

---

## API Access

Events accessible via:
- `Asset::find($id)->lifecycleEvents` (relationship)
- `AssetLifecycleEvent::where('asset_id', $id)->latest()->get()`

---

## Troubleshooting

| Issue | Resolution |
|-------|------------|
| Missing events | Check `AssetLifecycleService` was used (not direct model update) |
| Phase not auto-updating | Verify status→phase mapping in `AssetLifecycleService::$statusPhaseMap` |
| Duplicate events | Ensure `saveQuietly()` used in service, not `save()` |
| Events not in order | Sort by `event_at` (not `created_at`) |

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Management | [03-asset-management.md](03-asset-management.md) |
| Asset Assignments | [05-asset-assignments.md](05-asset-assignments.md) |
| Asset Transfers | [05-asset-assignments.md#asset-transfers-location-to-location](05-asset-assignments.md#asset-transfers-location-to-location) |
| Audit Logs | [Administration → Audit Logs] |

---

[SCREENSHOT: Lifecycle Events list with filters]
[SCREENSHOT: Asset View → Lifecycle Events tab timeline]
[SCREENSHOT: Event detail modal with JSON data]
[SCREENSHOT: Change Status modal creating event]