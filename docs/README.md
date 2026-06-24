# IMS Documentation

**Inventory Management System** — Built with Laravel 13.7 & Filament 5.0

---

## Documentation Index

### 📖 [User Guide](user-guide/) — For daily operators
| #  | Document                                                          | Description                                  |
|----|-------------------------------------------------------------------|----------------------------------------------|
| 01 | [Getting Started](user-guide/01-getting-started.md)               | Login, navigation, dashboard, profile        |
| 02 | [Core Concepts](user-guide/02-core-concepts.md)                   | Statuses, lifecycle phases, enums reference  |
| 03 | [Asset Management](user-guide/03-asset-management.md)             | Assets CRUD, media, custom fields            |
| 04 | [Asset Components](user-guide/04-asset-components.md)             | Components, accessories, dependencies        |
| 05 | [Asset Assignments](user-guide/05-asset-assignments.md)           | Assign/return/transfer workflows             |
| 06 | [Asset Lifecycle](user-guide/06-asset-lifecycle.md)               | Status changes, phases, event history        |
| 07 | [Inventory Warehouses](user-guide/07-inventory-warehouses.md)     | Warehouse types, setup, capacity             |
| 08 | [Inventory Stocks](user-guide/08-inventory-stocks.md)             | Stock levels, reorder points, alerts         |
| 09 | [Inventory Transactions](user-guide/09-inventory-transactions.md) | 9 transaction types, audit trail             |
| 10 | [Stock Takes](user-guide/10-stock-takes.md)                       | V2: Full/cycle counts, variance workflow     |
| 11 | [Procurement](user-guide/11-procurement.md)                       | Purchase orders, receipts, vendors           |
| 12 | [Work Orders](user-guide/12-work-orders.md)                       | Creation, tasks, SLA, completion             |
| 13 | [Maintenance](user-guide/13-maintenance.md)                       | Records, scheduling, types                   |
| 14 | [Warranties](user-guide/14-warranties.md)                         | Registration, claims, renewals               |
| 15 | [Software Licenses](user-guide/15-software-licenses.md)           | Pools, allocations, seat tracking            |
| 16 | [Alerts & Monitoring](user-guide/16-alerts-monitoring.md)         | Alert types, acknowledgment, channels        |
| 17 | [Dashboard Widgets](user-guide/17-dashboard-widgets.md)           | 5 widgets, customization                     |
| 18 | [Administration](user-guide/18-administration.md)                 | Users, departments, locations, vendors, tags |
| 19 | [Disposal](user-guide/19-disposal.md)                             | V2: Disposal requests, methods               |
| 20 | [Search, Filter & Export](user-guide/20-search-filter-export.md)  | Table features, bulk actions                 |
| 21 | [Keyboard Shortcuts](user-guide/21-keyboard-shortcuts.md)         | Productivity tips                            |
| 22 | [Troubleshooting](user-guide/22-troubleshooting.md)               | Common issues, FAQs                          |
| 23 | [Glossary](user-guide/23-glossary.md)                             | Terminology reference                        |

---

### ⚙️ [Admin Guide](admin-guide/) — For system administrators
| # | Document | Description |
|---|----------|-------------|
| 01 | [Installation](admin-guide/01-installation.md) | Setup, config, migrations, seeding |
| 02 | [Configuration](admin-guide/02-configuration.md) | Panel config, navigation groups, themes |
| 03 | [User Roles](admin-guide/03-user-roles.md) | UserType, permissions, access control |
| 04 | [Scheduled Jobs](admin-guide/04-scheduled-jobs.md) | Cron, queue workers, job monitoring |
| 05 | [Notifications](admin-guide/05-notifications.md) | Slack, email, database channels |
| 06 | [Backup & Recovery](admin-guide/06-backup-recovery.md) | Data backup strategies |
| 07 | [Security](admin-guide/07-security.md) | Auth, audit, compliance |

---

### 👨‍💻 [Developer Guide](developer-guide/) — For developers
| # | Document | Description |
|---|----------|-------------|
| 01 | [Architecture](developer-guide/01-architecture.md) | Service layer, events, DTOs, patterns |
| 02 | [Adding Resources](developer-guide/02-adding-resources.md) | Filament v5 resource patterns |
| 03 | [Enums & Traits](developer-guide/03-enums-traits.md) | Creating enums, using traits |
| 04 | [Services & Events](developer-guide/04-services-events.md) | Service patterns, event dispatch |
| 05 | [Testing](developer-guide/05-testing.md) | Pest, factories, test patterns |
| 06 | [API Reference](developer-guide/06-api-reference.md) | Service method signatures |

---

## Quick Links

- **GitHub Repository**: [Link to repo]
- **Filament Documentation**: https://filamentphp.com/docs/5.x
- **Laravel Documentation**: https://laravel.com/docs/13.x

---

## Navigation Tips

- Use **Cmd/Ctrl + K** in Filament for global search
- Sidebar groups: **Asset Management**, **Software & Licenses**, **Operation**, **Inventory Management**, **System**
- Dashboard widgets show real-time metrics (click to drill down)
- All tables support: column toggle, filters, bulk actions, export

---

## Version & Maintenance

| Item | Detail |
|------|--------|
| **App Version** | See `composer.json` |
| **Docs Updated** | June 2026 |
| **Maintained By** | [Team/Contact] |
| **Feedback** | Create GitHub issue or PR |

---

> **Note**: This documentation is written for the Filament admin panel interface. API documentation (if available) is maintained separately.
