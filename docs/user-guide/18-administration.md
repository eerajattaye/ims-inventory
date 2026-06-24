# Administration

System-wide configuration: users, departments, locations, vendors, tags, and more.

---

## Navigation

**System → [Users | Departments | Locations | Vendors | Tags | Alerts]**

---

## Users

**System → Users**

### User Types (4)

| Type | Color | Permissions |
|------|-------|-------------|
| `admin` | danger | Full access, user management, config |
| `manager` | warning | Resource management, approvals, reports |
| `technician` | info | Assigned work orders, asset updates |
| `viewer` | gray | Read-only access |

### User Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | Display name |
| Email | Yes | Login, notifications |
| Password | On create | Auto-generated if blank |
| Type | Yes | From 4 types |
| Department | No | For routing, reporting |
| Location | No | Default location |
| Email Verified | Auto | Timestamp |
| Is Active | Yes | Toggle access |

### User Actions
- **Impersonate** (Admin only) — Login as user
- **Reset Password** — Sends reset email
- **Verify Email** — Resends verification

### Filters
- Type, Department, Location
- Active/Inactive
- Email Verified

---

## Departments

**System → Departments**

### Department Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | Unique |
| Code | Auto | Short code |
| Parent Department | No | Hierarchy |
| Description | No | |
| Cost Center | No | For finance |
| Budget | No | Annual budget |
| Manager | No | User (type=manager) |

### Hierarchy
- Unlimited depth (parent/child)
- Rollup reporting (budget, assets, users)
- Inheritance: child inherits parent's manager if none set

### Department View Tabs
| Tab | Contents |
|-----|----------|
| Overview | Summary, budget utilization |
| Assets | Assets assigned to dept |
| Users | Users in dept |
| Work Orders | WOs for dept assets |

---

## Locations

**System → Locations**

### Location Types (8)

| Type | Color | Description |
|------|-------|-------------|
| `headquarters` | purple | Main office |
| `data_center` | danger | Server facility |
| `regional_office` | primary | Branch office |
| `cell_tower` | gray | Telecom tower |
| `exchange` | info | Network exchange |
| `warehouse` | warning | Storage facility |
| `customer_site` | success | Client premises |
| `pop` | gray | Point of Presence |

### Location Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | |
| Type | Yes | From 8 types |
| Parent Location | No | Hierarchy |
| Address | No | Full address |
| Coordinates | No | Lat/Long |
| Timezone | No | For scheduling |
| Default Warehouse | No | For procurement receipts |
| Contact Person | No | |
| Contact Phone/Email | No | |

### Hierarchy
- Unlimited depth
- Asset/warehouse/user assignment at any level
- Rollup: assets in child locations included in parent reports

### Location View Tabs
| Tab | Contents |
|-----|----------|
| Overview | Summary, contact, map |
| Assets | Assets at this location |
| Warehouses | Warehouses in location |
| Work Orders | WOs at location |
| Manage Assets | Quick asset assignment |
| Manage Warehouses | Quick warehouse creation |

---

## Vendors

**System → Vendors**

### Vendor Tiers (3)

| Tier | Color | Benefits |
|------|-------|----------|
| `standard` | primary | Standard terms |
| `preferred` | info | Priority support, pricing |
| `strategic` | warning | Partnership, co-planning |

### Vendor Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | |
| Tier | Yes | From 3 tiers |
| Status | Auto | Active/Inactive |
| Website | No | |
| Support Phone | No | |
| Support Email | No | |
| Billing Address | No | |
| Shipping Address | No | |
| Payment Terms | No | Net 30, etc. |
| Account Manager | No | Internal user |
| Notes | No | |

### Vendor View Tabs
| Tab | Contents |
|-----|----------|
| Overview | Summary, tier, contacts |
| Assets | Assets from this vendor |
| Procurement Orders | PO history |
| Performance | On-time, quality metrics (if tracked) |

---

## Tags

**System → Tags**

Universal tagging system (morphToMany) — applies to Assets, Work Orders, Vendors, etc.

### Tag Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | Unique |
| Slug | Auto | URL-friendly |
| Color | No | Hex color for badge |
| Description | No | |

### Using Tags
1. **Create Tags** in Tags resource
2. **Apply Tags** on any resource with tag field (Assets, WOs, etc.)
3. **Filter by Tag** in list views
4. **Bulk Tag** — Select multiple → Bulk Action → Sync Tags

### Tag Sync (API)
```php
$asset->syncTags(['critical', 'production', 'linux']);
```

---

## Alerts (Admin View)

**System → Alerts** — Same as [Alerts & Monitoring](16-alerts-monitoring.md) but with admin actions:

### Additional Admin Actions
- **Force Resolve** — Any status → resolved
- **Delete** — Remove alert (soft)
- **Configure Rules** — Thresholds, recipients (code-level)

---

## Racks

**System → Racks** (if resource exists)

### Rack Types (3)

| Type | Description |
|------|-------------|
| `open` | Open frame |
| `enclosed` | Locked cabinet |
| `wall_mount` | Wall-mounted |

### Rack Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | |
| Type | Yes | From 3 types |
| Location | Yes | Physical location |
| U Height | Yes | Total rack units (e.g., 42U) |
| Power Capacity | No | kW |
| Cooling Capacity | No | kW |
| Notes | No | |

### Rack View
- Visual U-position map (if implemented)
- Assets assigned to rack
- Available U space

---

## Asset Types & Categories

**Asset Management → Asset Types / Asset Categories**

### Asset Category
- High-level grouping (Compute, Network, Storage, etc.)
- Hierarchical (parent/child)

### Asset Type
- Specific model/class (Dell PowerEdge R750, Cisco Catalyst 9300)
- Links to Category
- Default attributes: maintenance interval, depreciation, etc.

---

## SLA Definitions

**System → SLA Definitions**

### SLA Fields
| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | e.g., "P1 Critical" |
| Applicable To | Yes | Asset / Work Order / Service |
| Priority | For WO | P1–P4 |
| Response Time (min) | Yes | First response |
| Resolution Time (min) | Yes | Full resolution |
| Business Hours Only | Yes | Exclude nights/weekends |
| Timezone | Yes | For calculation |
| Exclusions | No | Holidays, maintenance windows |

### SLA Calculation
- Response: Created → First status change to `in_progress`
- Resolution: Created → Status → `completed`
- Pauses on `on_hold` (configurable)

---

## Best Practices

| Area | Practice |
|------|----------|
| Users | Deactivate (not delete) leavers; reassign assets first |
| Departments | Keep hierarchy shallow (max 3 levels) |
| Locations | Set default warehouse for each |
| Vendors | Review tier quarterly |
| Tags | Standardize naming convention (lowercase, hyphens) |
| SLAs | Define for all priority/type combos |

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Assignments | [05-asset-assignments.md](05-asset-assignments.md) |
| Procurement | [11-procurement.md](11-procurement.md) |
| Work Orders | [12-work-orders.md](12-work-orders.md) |
| Alerts | [16-alerts-monitoring.md](16-alerts-monitoring.md) |

---

[SCREENSHOT: User list with type badges]
[SCREENSHOT: Department hierarchy view]
[SCREENSHOT: Location view with map]
[SCREENSHOT: Vendor tier badges]
[SCREENSHOT: Tag management with colors]
[SCREENSHOT: SLA Definition form]