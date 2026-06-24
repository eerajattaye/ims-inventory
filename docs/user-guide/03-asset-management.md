# Asset Management

Assets are the core entities in IMS. This guide covers creating, viewing, editing, and managing assets throughout their lifecycle.

---

## Navigation

**Asset Management → Assets**

---

## Asset List View

The list table includes these key columns:

| Column | Description |
|--------|-------------|
| **Asset Tag** | Unique identifier (auto-generated or manual) |
| **Name** | Descriptive name |
| **Type** | Asset type (Server, Laptop, Switch, etc.) |
| **Category** | Asset category grouping |
| **Status** | Current state (27 possible values) |
| **Phase** | Lifecycle phase (8 phases) |
| **Location** | Physical location |
| **Assigned To** | Current assignee (user/dept/location/WO) |
| **Current Value** | Book value after depreciation |
| **Components** | Count of linked components |
| **Accessories** | Count of linked accessories |
| **Warranty** | Active warranty indicator |
| **Next Maintenance** | Due date if scheduled |

### Table Actions
- **View** — Full detail page
- **Edit** — Modify (disabled if actively assigned)
- **Delete** — Soft delete (restore available)
- **Bulk Actions** — Delete, Force Delete, Restore, Export

### Filters Available
- Status (multi-select)
- Lifecycle Phase
- Location
- Category
- Asset Type
- Assignment status (assigned/free)
- Warranty status (active/expiring/none)
- Maintenance due (overdue/upcoming/none)
- Critical alerts (yes/no)
- Date ranges (created, purchased, deployed)

---

## Creating an Asset

**Click "Create Asset" → Fill required sections:**

### 1. Basic Information
| Field | Required | Notes |
|-------|----------|-------|
| Asset Tag | Auto | Auto-generated if blank (format: AST-YYYY-NNNN) |
| Name | Yes | Descriptive name |
| Asset Type | Yes | Select from configured types |
| Category | Yes | Select from categories |
| Status | Yes | Default: `draft` |
| Lifecycle Phase | Auto | Set from status |

### 2. Location & Physical
| Field | Required | Notes |
|-------|----------|-------|
| Location | No | Physical location |
| Rack | No | Rack assignment (U position) |
| Position Details | No | JSON: `{ "rack": "R1", "u_position": 10, "u_height": 2 }` |

### 3. Financial
| Field | Required | Notes |
|-------|----------|-------|
| Purchase Cost | No | Original cost |
| Purchase Date | No | For depreciation start |
| Deployment Date | No | When put into service |
| Vendor | No | Procurement vendor |
| Procurement Order | No | Link to PO |

### 4. Dates & Lifecycle
| Field | Notes |
|-------|-------|
| End of Life Date | Planned retirement |
| End of Support Date | Vendor support end |
| Lease End Date | If leased asset |

### 5. Technical
| Field | Type | Notes |
|-------|------|-------|
| Network Configuration | JSON | IP, VLAN, port config |
| Firmware Info | JSON | Version, last updated |
| Custom Attributes | JSON | Flexible key-value |
| Metadata | JSON | System metadata |

### 6. Maintenance
| Field | Notes |
|-------|-------|
| Maintenance Interval (days) | Auto-calculates next date |
| Last Maintenance Date | Set on completion |
| Next Maintenance Date | Auto or manual |

---

## Viewing an Asset

The **View** page uses tabs:

| Tab | Contents |
|-----|----------|
| **Overview** | Summary, key metrics, quick actions |
| **Components** | Sub-components with status |
| **Accessories** | Attached/detached accessories |
| **Warranties** | Active/expired warranties |
| **Maintenance** | Maintenance records |
| **Lifecycle Events** | Complete status/phase history |
| **Assignments** | Current & historical assignments |
| **Transfers** | Location transfer history |
| **Dependencies** | Upstream/downstream relationships |
| **Metrics** | Performance metrics (CPU, memory, etc.) |
| **Media** | Attached images, documents |

### Quick Actions (Header)
- **Change Status** — Update status with reason
- **Assign** — Assign to user/dept/location/WO
- **Request Transfer** — Move to another location
- **Request Disposal** — Start retirement process
- **Edit** — Modify details

---

## Editing an Asset

**Click "Edit" on list or view page.**

> **Restriction**: Editing is **disabled** if the asset has an **active assignment**. Return the asset first via Assignments.

### Editable Sections
All creation fields except:
- Asset Tag (immutable after creation)
- System-generated timestamps

---

## Changing Asset Status

**Action: "Change Status"**

1. Select new status from dropdown
2. **Required**: Enter reason/description
3. Optional: Link to Work Order, Approval ID
4. Confirm

### What Happens
- Status updated immediately
- **Lifecycle phase auto-updates** per mapping
- **AssetLifecycleEvent** created (status_change)
- **AssetStatusChanged** event dispatched
- Listeners: LogAssetStatusChange, UpdateAssetLifecyclePhase
- Notifications sent if configured

### Status → Phase Mapping
| Status | Auto Phase |
|--------|------------|
| ordered | procurement |
| received | receipt |
| deployed | deployment |
| in_use | operation |
| under_maintenance | maintenance |
| retired | decommission |
| disposed | disposal |

---

## Media & Attachments

Assets support **Spatie MediaLibrary** for files:

### Supported
- Images (preview in Media tab)
- PDFs (manuals, warranties, invoices)
- Documents (specs, certificates)

### How to Add
1. View asset → **Media** tab
2. Click **Add Media**
3. Upload file(s)
4. Optional: Add custom properties (tags, description)

### Collections
- `default` — General attachments
- `images` — Photos, diagrams
- `documents` — PDFs, manuals

---

## Custom Attributes (JSON)

Use **Custom Attributes** for flexible data not in standard fields:

```json
{
  "serial_number": "SN123456",
  "mac_address": "00:1A:2B:3C:4D:5E",
  "ip_address": "10.0.1.50",
  "operating_system": "Ubuntu 22.04",
  "cpu_cores": 16,
  "ram_gb": 64,
  "storage_tb": 2
}
```

> **Tip**: Use consistent keys across similar asset types for reporting.

---

## Network Configuration (JSON)

Store network details:

```json
{
  "ip_address": "10.0.1.50",
  "subnet_mask": "255.255.255.0",
  "gateway": "10.0.1.1",
  "vlan": 100,
  "port": "Gi1/0/24",
  "switch": "core-sw-01",
  "mac_address": "00:1A:2B:3C:4D:5E"
}
```

---

## Deleting an Asset

### Soft Delete (Default)
- Click **Delete** → Asset hidden, restorable
- Relations preserved
- Use **Trashed** filter to see

### Force Delete (Permanent)
- Enable **Trashed** filter
- Click **Force Delete** on trashed asset

> **Blocked if**: Active assignments, in-progress work orders, active warranties exist.
> Error message lists blocking relations.

---

## Bulk Operations

Select multiple assets → **Bulk Actions**:

| Action | Use Case |
|--------|----------|
| Delete | Soft delete multiple |
| Force Delete | Permanently remove (trashed only) |
| Restore | Recover soft-deleted |
| Export | CSV/Excel export |

---

## Asset Tag Format

Default: `AST-YYYY-NNNN` (e.g., `AST-2026-0042`)

Customize in `AssetCreationService` or via config.

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Components | [04-asset-components.md](04-asset-components.md) |
| Asset Assignments | [05-asset-assignments.md](05-asset-assignments.md) |
| Asset Lifecycle | [06-asset-lifecycle.md](06-asset-lifecycle.md) |
| Asset Transfers | [Transfers guide] |
| Warranties | [14-warranties.md](14-warranties.md) |
| Maintenance | [13-maintenance.md](13-maintenance.md) |

---

[SCREENSHOT: Asset list table with filters]
[SCREENSHOT: Create asset form - Basic Information section]
[SCREENSHOT: Create asset form - Financial section]
[SCREENSHOT: Asset view page - Overview tab]
[SCREENSHOT: Asset view page - Media tab]
[SCREENSHOT: Change Status modal]