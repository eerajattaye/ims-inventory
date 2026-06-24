# Search, Filter & Export

Master Filament's powerful table features for finding, analyzing, and exporting data.

---

## Global Search

**Shortcut**: `Cmd/Ctrl + K` (anywhere in admin panel)

Searches across:
- Assets (tag, name, serial)
- Work Orders (title, ID)
- Users (name, email)
- Procurement Orders (number, vendor)
- Licenses (name, key)
- And more...

### Tips
- Use quotes for exact: `"AST-2026-0042"`
- Prefix with resource: `asset: server`
- Recent searches remembered

---

## Table Filters

Every resource list has a **Filter Sidebar** (toggle with funnel icon).

### Filter Types

| Type | UI | Example |
|------|----|---------|
| **Select** | Dropdown | Status, Type, Priority |
| **Multi-Select** | Checkboxes | Multiple statuses |
| **Date Range** | Calendar | Created between dates |
| **Date** | Single date | Due on specific date |
| **Text** | Input | Search name, tag |
| **Relationship** | Select + search | Vendor, Location, User |
| **Boolean** | Toggle | Active, Auto Renew |
| **Custom** | Defined per resource | "Expiring Soon", "Low Stock" |

### Applying Filters
1. Click **Filters** button (funnel)
2. Set desired filters
3. Click **Apply** (or auto-applies)
4. Active filters show as chips above table
5. Click **X** on chip to remove single
6. Click **Clear All** to reset

### Saving Filter Presets (if implemented)
1. Set filters
2. Click **Save Preset**
3. Name it (e.g., "My Open WOs")
4. Access from **Presets** dropdown

---

## Column Visibility

**Click Columns button** (table icon) → Toggle columns on/off

- **Hidden columns** still exported
- **Preference** saved per user per resource
- **Reset** → Restore defaults

---

## Sorting

- Click column header → Ascending
- Click again → Descending
- Click third time → Clear sort
- **Multi-sort**: Hold `Shift` + click additional columns

### Default Sort
Defined per resource (e.g., Assets: `created_at desc`)

---

## Bulk Actions

**Select rows** (checkboxes) → **Bulk Actions dropdown** appears

### Common Bulk Actions
| Action | Resources |
|--------|-----------|
| **Delete** | Soft delete selected |
| **Force Delete** | Permanently delete (trashed only) |
| **Restore** | Recover soft-deleted |
| **Export** | CSV/Excel of selected |
| **Custom** | Resource-specific (e.g., Bulk Assign, Bulk Extend) |

### Select All
- **Checkbox in header** → Selects visible page
- **"Select all X records"** banner → Selects all filtered

---

## Export

### From List View
1. Apply filters/sort
2. Select rows (or none for all filtered)
3. Bulk Actions → **Export**
4. Choose format: **CSV** / **Excel**
5. Download

### Export Options
| Option | Description |
|--------|-------------|
| **All Columns** | Includes hidden columns |
| **Visible Columns Only** | Current view |
| **With Relationships** | Includes related data (may be large) |
| **Formatted** | Human-readable (dates, currency) |
| **Raw** | Database values |

### Large Exports
- > 1000 rows → Queued export (notification when ready)
- Check **Notifications** bell for download link

---

## Table Density & Layout

**Density Toggle** (top-right of table):
- **Compact** — More rows, smaller padding
- **Standard** — Default
- **Comfortable** — More whitespace

---

## Keyboard Navigation in Tables

| Key | Action |
|-----|--------|
| `↑/↓` | Navigate rows |
| `→` | Expand row (if detail) |
| `←` | Collapse row |
| `Enter` | Open row action (View/Edit) |
| `Space` | Toggle row selection |
| `Shift + Space` | Select range |
| `Cmd/Ctrl + A` | Select all visible |
| `Esc` | Clear selection |

---

## Resource-Specific Features

### Assets
- **Filters**: Status, Phase, Location, Category, Assignment, Warranty, Maintenance
- **Custom**: "With Critical Alerts", "Expiring Warranties", "Due Maintenance"

### Work Orders
- **Filters**: Type, Status, Priority, SLA Status, Assigned To
- **Custom**: "Breached", "At Risk", "My WOs"

### Inventory Stock
- **Filters**: Warehouse, Status (OK/Low/Out), Category
- **Custom**: "Below Reorder", "Zero Available"

### Alerts
- **Filters**: Type, Severity, Status, Asset
- **Custom**: "My Alerts", "Unacknowledged Critical"

---

## Advanced Filtering (Query Builder)

> **Note**: If implemented via Filament's Query Builder

1. Click **Advanced Filter** (if available)
2. Build conditions: `Field` `Operator` `Value`
3. Groups: AND / OR
4. Save as preset

### Common Operators
| Operator | Use For |
|----------|---------|
| `=` / `!=` | Exact match |
| `contains` / `not_contains` | Text search |
| `>` / `<` / `>=` / `<=` | Numbers, dates |
| `between` | Date/number ranges |
| `in` / `not_in` | Multiple values |
| `is_null` / `is_not_null` | Empty check |

---

## Performance Tips

| Tip | Reason |
|-----|--------|
| Use filters before sorting | Reduces dataset |
| Limit exports to needed columns | Faster generation |
| Use "Select all" for bulk delete | Avoids pagination |
| Save common filter combos | One-click access |

---

## Related Resources

| Resource | Link |
|----------|------|
| Keyboard Shortcuts | [21-keyboard-shortcuts.md](21-keyboard-shortcuts.md) |
| Dashboard Widgets | [17-dashboard-widgets.md](17-dashboard-widgets.md) |

---

[SCREENSHOT: Filter sidebar with multiple filter types]
[SCREENSHOT: Column visibility dropdown]
[SCREENSHOT: Bulk actions dropdown]
[SCREENSHOT: Export modal with options]
[SCREENSHOT: Advanced query builder (if available)]