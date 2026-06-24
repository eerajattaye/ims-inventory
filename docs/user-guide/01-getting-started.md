# Getting Started

## Accessing the System

1. Navigate to your IMS URL (e.g., `https://ims.yourcompany.com/admin`)
2. Enter your email and password
3. Complete 2FA if enabled
4. You'll land on the **Dashboard**

> **First Login**: If you're a new user, an admin must create your account. You'll receive an email to set your password.

---

## Dashboard Overview

The dashboard provides a real-time snapshot of your inventory operations:

| Widget                    | Description                                             |
|---------------------------|---------------------------------------------------------|
| **Asset Status Overview** | Total assets, In Use, Under Maintenance, Retired counts |
| **Low Stock**             | Items below reorder point across warehouses             |
| **Upcoming Maintenance**  | Assets due for maintenance in the next 7 days           |
| **Active Alerts**         | Critical/High severity alerts requiring attention       |
| **SLA Performance**       | Work order SLA compliance metrics                       |

Click any widget to drill down to the full resource list.

---

## Navigation

### Sidebar Structure

```
Asset Management
├── Assets
├── Asset Categories
├── Asset Types
├── Asset Components
├── Asset Accessories
├── Asset Assignments
├── Asset Transfers
├── Asset Lifecycle Events
└── Software Licenses

Software & Licenses
└── Licenses

Operation
├── Work Orders
└── Procurement Orders

Inventory Management
├── Warehouses
├── Stock
├── Transactions
├── Maintenance Records
└── Warranties

System
├── Users
├── Departments
├── Locations
├── Vendors
├── Tags
└── Alerts
```

### Quick Navigation

- **Global Search**: Press `Cmd/Ctrl + K` anywhere to search assets, work orders, users, etc.
- **Breadcrumbs**: Top of each page shows your location
- **Resource Tabs**: List, Create, View, Edit pages

---

## User Profile & Preferences

Click your avatar (top-right) → **Profile** to:
- Update name, email, password
- Enable/disable **Dark Mode**
- Configure **notification preferences**
- View **API tokens** (if applicable)

---

## Notifications

The **bell icon** (top-right) shows:
- Database notifications (alerts, assignments, mentions)
- **Mark as read** individually or **Mark all as read**
- Click to navigate to the related resource

> **Email/Slack**: Admins can configure additional channels in [Notifications Config](admin-guide/05-notifications.md).

---

## Keyboard Shortcuts

| Shortcut       | Action                      |
|----------------|-----------------------------|
| `Cmd/Ctrl + K` | Global search               |
| `Esc`          | Close modals/dropdowns      |
| `Tab`          | Navigate form fields        |
| `Enter`        | Submit forms (when focused) |

[Full shortcuts reference →](21-keyboard-shortcuts.md)

---

## Next Steps

1. **Explore the Dashboard** — Review widgets for immediate action items
2. **Check Alerts** — Acknowledge/resolve any critical alerts
3. **Browse Assets** — Start with [Asset Management](03-asset-management.md)
4. **Review your Assignments** — See [Asset Assignments](05-asset-assignments.md)

---

[SCREENSHOT: Dashboard with all 5 widgets visible]
[SCREENSHOT: Sidebar navigation expanded]
[SCREENSHOT: User profile dropdown menu]
