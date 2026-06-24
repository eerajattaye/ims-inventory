# Asset Components, Accessories & Dependencies

Assets can have three types of related items: **Components** (sub-parts), **Accessories** (peripherals), and **Dependencies** (relationships).

---

## Navigation

**Asset Management → Asset Components / Asset Accessories / Asset Dependencies**

Or from **Asset View → Components / Accessories / Dependencies tabs**

---

## Asset Components

Components are **integral sub-parts** of an asset (e.g., CPU, RAM, HDD in a server).

### Component Statuses

| Status | Color | Description |
|--------|-------|-------------|
| `operational` | success | Working normally |
| `degraded` | warning | Performance reduced |
| `failed` | danger | Not functioning |
| `replaced` | info | Swapped out |
| `removed` | gray | Physically removed |

### Managing Components

**From Asset View → Components tab:**

1. **Add Component** → Fill:
   - Name (e.g., "Primary CPU")
   - Type/Model
   - Serial Number
   - Status (default: `operational`)
   - Install Date
   - Notes

2. **Edit Component** → Update status, notes

3. **Remove Component** → Sets status to `removed`, retains history

### Component List Columns
- Name, Type/Model, Serial, Status, Install Date, Actions

---

## Asset Accessories

Accessories are **detachable peripherals** (e.g., monitor, keyboard, dock, cables).

### Accessory Statuses

| Status | Color | Description |
|--------|-------|-------------|
| `attached` | success | Currently connected |
| `detached` | warning | Stored separately |
| `lost` | danger | Cannot be located |
| `damaged` | danger | Physically damaged |

### Managing Accessories

**From Asset View → Accessories tab:**

1. **Add Accessory** → Fill:
   - Name (e.g., "Dell 27\" Monitor")
   - Type/Model
   - Serial Number
   - Status (default: `attached`)
   - Assigned Date
   - Notes

2. **Detach Accessory** → Status → `detached` (stays linked to asset)

3. **Reattach** → Status → `attached`

4. **Mark Lost/Damaged** → Updates status, creates lifecycle event

### Accessory List Columns
- Name, Type/Model, Serial, Status, Assigned Date, Actions

---

## Asset Dependencies

Dependencies define **relationships between assets** (not parent-child hierarchy).

### Dependency Types (10)

| Type | Direction | Description |
|------|-----------|-------------|
| `requires` | → | This asset requires the target |
| `powered_by` | → | This asset gets power from target |
| `connected_to` | ↔ | Physical/network connection |
| `upstream_of` | → | Data flows from this to target |
| `downstream_of` | → | Data flows from target to this |
| `clustered_with` | ↔ | Part of same HA cluster |
| `backed_up_by` | → | Target backs up this asset |
| `failover_for` | → | This asset fails over to target |
| `part_of` | → | This is component of target system |

### Managing Dependencies

**From Asset View → Dependencies tab:**

1. **Add Dependency** → Select:
   - **Depends On Asset** (target asset)
   - **Dependency Type** (from list above)
   - **Description** (optional)

2. **View Reverse Dependencies** — Assets that depend on this one

### Dependency Graph

The system tracks:
- **Outgoing** — This asset depends on others
- **Incoming** — Other assets depend on this

> **Use Case**: Impact analysis before maintenance. If `core-sw-01` goes down, what assets are affected?

---

## Parent-Child Hierarchy (Separate)

Assets also support **parent-child** for logical grouping:

- **Parent Asset** — Container (e.g., Rack, Chassis, Cluster)
- **Children** — Assets within (e.g., Blades in chassis)

Managed via **Asset → Parent Asset** field (self-referencing).

> Different from Dependencies: Hierarchy = containment; Dependencies = functional relationship.

---

## Bulk Operations

From component/accessory list views:

| Action | Applies To |
|--------|------------|
| Delete | Components, Accessories |
| Status Update | Components, Accessories |
| Export | All three types |

---

## Lifecycle Events

All component/accessory/dependency changes create **AssetLifecycleEvent**:

| Event Type | Trigger |
|------------|---------|
| `component_added` | Component created |
| `component_status_changed` | Component status updated |
| `component_removed` | Component removed |
| `accessory_attached` | Accessory status → attached |
| `accessory_detached` | Accessory status → detached |
| `accessory_lost` | Accessory status → lost |
| `dependency_added` | Dependency created |
| `dependency_removed` | Dependency deleted |

---

## Best Practices

### Components
- Add all field-replaceable units (FRUs) at deployment
- Update status immediately on failure
- Use `replaced` not `removed` when swapping (keeps history)

### Accessories
- Track all peripherals assigned with asset
- Detach (not delete) when moved to another asset
- Audit quarterly: physical vs. recorded

### Dependencies
- Document critical path dependencies
- Review before changes/maintenance
- Use `clustered_with` for HA pairs
- Use `part_of` for microservice/system mapping

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Management | [03-asset-management.md](03-asset-management.md) |
| Asset Lifecycle Events | [06-asset-lifecycle.md](06-asset-lifecycle.md) |
| Asset Assignments | [05-asset-assignments.md](05-asset-assignments.md) |

---

[SCREENSHOT: Asset Components tab with status badges]
[SCREENSHOT: Add Component modal]
[SCREENSHOT: Asset Accessories tab]
[SCREENSHOT: Add Dependency modal with type dropdown]
[SCREENSHOT: Dependency graph view (if implemented)]