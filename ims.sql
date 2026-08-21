-- -------------------------------------------------------------
-- -------------------------------------------------------------
-- TablePlus 1.6.8
--
-- https://tableplus.com/
--
-- Database: mysql
-- Generation Time: 2026-07-21 21:57:48.053480
-- -------------------------------------------------------------

-- Save current session settings and set optimal values for import
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0;
SET NAMES utf8mb4;

CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1051 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `alerts` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alert_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('critical','high','medium','low','info') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alert_data` json DEFAULT NULL,
  `status` enum('active','acknowledged','resolved','dismissed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `acknowledged_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `resolved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `triggered_at` timestamp NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `notification_channels` json DEFAULT NULL,
  `is_recurring` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alerts_status_severity_index` (`status`,`severity`),
  KEY `alerts_triggered_at_index` (`triggered_at`),
  KEY `alerts_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `alerts_resolved_by_foreign` (`resolved_by`),
  KEY `alerts_asset_id_foreign` (`asset_id`),
  CONSTRAINT `alerts_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `alerts_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `alerts_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_accessories` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `accessory_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manufacturer` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `part_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('attached','detached','lost','damaged') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'attached',
  `quantity` int NOT NULL DEFAULT '1',
  `specifications` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_accessories_asset_id_foreign` (`asset_id`),
  CONSTRAINT `asset_accessories_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_assignments` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `assignment_type` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `assignable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `assignable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `assigned_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_at` timestamp NOT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `assignment_conditions` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_assignments_asset_id_is_active_index` (`asset_id`,`is_active`),
  KEY `asset_assignments_assignable_type_assignable_id_index` (`assignable_type`,`assignable_id`),
  KEY `asset_assignments_assigned_by_foreign` (`assigned_by`),
  CONSTRAINT `asset_assignments_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `asset_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_categories` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_category_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tracking_type` enum('serialized','consumable') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'serialized',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `depreciation_life_years` int NOT NULL DEFAULT '5',
  `depreciation_method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'straight_line',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asset_categories_code_unique` (`code`),
  KEY `asset_categories_parent_category_id_is_active_index` (`parent_category_id`,`is_active`),
  CONSTRAINT `asset_categories_parent_category_id_foreign` FOREIGN KEY (`parent_category_id`) REFERENCES `asset_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_components` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `component_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manufacturer` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `part_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `status` enum('operational','degraded','failed','replaced','removed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'operational',
  `capacity` decimal(15,2) DEFAULT NULL,
  `capacity_unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `install_date` date DEFAULT NULL,
  `warranty_end_date` date DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_components_component_type_id_foreign` (`component_type_id`),
  KEY `asset_components_asset_id_foreign` (`asset_id`),
  CONSTRAINT `asset_components_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `asset_components_component_type_id_foreign` FOREIGN KEY (`component_type_id`) REFERENCES `asset_types` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_dependencies` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `depends_on_asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dependency_type` enum('requires','powered_by','connected_to','upstream_of','downstream_of','clustered_with','backed_up_by','failover_for','part_of') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criticality` enum('critical','high','medium','low') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asset_dep_unique` (`asset_id`,`depends_on_asset_id`,`dependency_type`),
  KEY `asset_dependencies_depends_on_asset_id_foreign` (`depends_on_asset_id`),
  CONSTRAINT `asset_dependencies_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `asset_dependencies_depends_on_asset_id_foreign` FOREIGN KEY (`depends_on_asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_lifecycle_events` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_phase` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_phase` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `event_data` json DEFAULT NULL,
  `performed_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `performed_by_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_lifecycle_events_asset_id_event_at_index` (`asset_id`,`event_at`),
  KEY `asset_lifecycle_events_performed_by_foreign` (`performed_by`),
  CONSTRAINT `asset_lifecycle_events_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `asset_lifecycle_events_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_metrics` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `metric_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` decimal(15,4) NOT NULL,
  `unit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `measured_at` timestamp NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_metrics_asset_id_metric_type_measured_at_index` (`asset_id`,`metric_type`,`measured_at`),
  CONSTRAINT `asset_metrics_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_transfers` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requested_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `expected_transfer_date` timestamp NULL DEFAULT NULL,
  `actual_transfer_date` timestamp NULL DEFAULT NULL,
  `chain_of_custody` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `transfer_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `verification_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_transfers_from_location_id_foreign` (`from_location_id`),
  KEY `asset_transfers_to_location_id_foreign` (`to_location_id`),
  KEY `asset_transfers_requested_by_foreign` (`requested_by`),
  KEY `asset_transfers_approved_by_foreign` (`approved_by`),
  KEY `asset_transfers_status_index` (`status`),
  KEY `asset_transfers_asset_id_foreign` (`asset_id`),
  CONSTRAINT `asset_transfers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `asset_transfers_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `asset_transfers_from_location_id_foreign` FOREIGN KEY (`from_location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `asset_transfers_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`),
  CONSTRAINT `asset_transfers_to_location_id_foreign` FOREIGN KEY (`to_location_id`) REFERENCES `locations` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asset_types` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `manufacturer` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `part_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `default_attributes` json DEFAULT NULL,
  `component_schema` json DEFAULT NULL,
  `accessory_schema` json DEFAULT NULL,
  `network_schema` json DEFAULT NULL,
  `default_purchase_cost` decimal(15,2) DEFAULT NULL,
  `default_salvage_value` decimal(15,2) DEFAULT NULL,
  `default_warranty_months` int NOT NULL DEFAULT '12',
  `default_lifecycle_months` int NOT NULL DEFAULT '60',
  `default_maintenance_interval_days` int NOT NULL DEFAULT '90',
  `power_requirements` json DEFAULT NULL,
  `environmental_requirements` json DEFAULT NULL,
  `compliance_class` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asset_types_code_unique` (`code`),
  KEY `asset_types_category_id_is_active_index` (`category_id`,`is_active`),
  CONSTRAINT `asset_types_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `asset_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `assets` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_tag` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rfid_tag` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','ordered','received','in_storage','deployed','in_use','under_maintenance','under_repair','reserved','disposed','pending_disposal','retired','lost','stolen','in_transit') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `lifecycle_phase` enum('procurement','receipt','deployment','operation','maintenance','upgrade','decommission','disposal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'procurement',
  `ownership` enum('owned','leased','rented','loaned') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'owned',
  `location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_cost` decimal(15,2) DEFAULT NULL,
  `current_value` decimal(15,2) DEFAULT NULL,
  `salvage_value` decimal(15,2) DEFAULT NULL,
  `replacement_cost` decimal(15,2) DEFAULT NULL,
  `insurance_value` decimal(15,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AFN',
  `purchase_date` date DEFAULT NULL,
  `deployment_date` date DEFAULT NULL,
  `end_of_life_date` date DEFAULT NULL,
  `end_of_support_date` date DEFAULT NULL,
  `lease_end_date` date DEFAULT NULL,
  `depreciation_method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `useful_life_months` int DEFAULT NULL,
  `monthly_depreciation` decimal(15,2) DEFAULT NULL,
  `accumulated_depreciation` decimal(15,2) NOT NULL DEFAULT '0.00',
  `vendor_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `procurement_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_reference` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mac_address` varchar(17) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firmware_info` json DEFAULT NULL,
  `os_version` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `custom_attributes` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `parent_asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_audit_date` date DEFAULT NULL,
  `next_audit_date` date DEFAULT NULL,
  `last_audit_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_maintenance_date` date DEFAULT NULL,
  `next_maintenance_date` date DEFAULT NULL,
  `maintenance_interval_days` int NOT NULL DEFAULT '90',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assets_asset_tag_unique` (`asset_tag`),
  UNIQUE KEY `assets_barcode_unique` (`barcode`),
  UNIQUE KEY `assets_rfid_tag_unique` (`rfid_tag`),
  KEY `assets_location_id_foreign` (`location_id`),
  KEY `assets_vendor_id_foreign` (`vendor_id`),
  KEY `assets_parent_asset_id_foreign` (`parent_asset_id`),
  KEY `assets_serial_number_index` (`serial_number`),
  KEY `assets_status_index` (`status`),
  KEY `assets_lifecycle_phase_index` (`lifecycle_phase`),
  KEY `assets_last_audit_by_foreign` (`last_audit_by`),
  KEY `assets_asset_type_id_foreign` (`asset_type_id`),
  KEY `assets_category_id_foreign` (`category_id`),
  KEY `assets_end_of_support_date_index` (`end_of_support_date`),
  KEY `assets_next_maintenance_date_index` (`next_maintenance_date`),
  KEY `assets_next_audit_date_index` (`next_audit_date`),
  CONSTRAINT `assets_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `assets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `asset_categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `assets_last_audit_by_foreign` FOREIGN KEY (`last_audit_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `assets_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `assets_parent_asset_id_foreign` FOREIGN KEY (`parent_asset_id`) REFERENCES `assets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `assets_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `changed_fields` json DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `session_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_user_id_index` (`user_id`),
  KEY `audit_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `departments` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_department_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `head_user_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget_allocation` decimal(15,2) DEFAULT NULL,
  `cost_center` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_code_unique` (`code`),
  KEY `departments_parent_department_id_foreign` (`parent_department_id`),
  KEY `departments_head_user_id_foreign` (`head_user_id`),
  CONSTRAINT `departments_head_user_id_foreign` FOREIGN KEY (`head_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `departments_parent_department_id_foreign` FOREIGN KEY (`parent_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `depreciation_schedules` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_cost` decimal(15,2) NOT NULL,
  `salvage_value` decimal(15,2) NOT NULL,
  `useful_life_months` int NOT NULL,
  `monthly_depreciation` decimal(15,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `yearly_schedule` json DEFAULT NULL,
  `accumulated_depreciation` decimal(15,2) NOT NULL DEFAULT '0.00',
  `current_book_value` decimal(15,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `depreciation_schedules_asset_id_foreign` (`asset_id`),
  CONSTRAINT `depreciation_schedules_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disposal_requests` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `disposal_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estimated_salvage_value` decimal(15,2) DEFAULT NULL,
  `actual_realized_value` decimal(15,2) DEFAULT NULL,
  `disposal_cost` decimal(15,2) DEFAULT NULL,
  `financial_impact` json DEFAULT NULL,
  `data_sanitized` tinyint(1) NOT NULL DEFAULT '0',
  `data_sanitization_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_of_destruction` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `environmental_compliance_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `completed_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `approval_chain` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `disposal_requests_requested_by_foreign` (`requested_by`),
  KEY `disposal_requests_approved_by_foreign` (`approved_by`),
  KEY `disposal_requests_completed_by_foreign` (`completed_by`),
  KEY `disposal_requests_status_index` (`status`),
  KEY `disposal_requests_disposal_method_index` (`disposal_method`),
  KEY `disposal_requests_asset_id_foreign` (`asset_id`),
  CONSTRAINT `disposal_requests_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `disposal_requests_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `disposal_requests_completed_by_foreign` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `disposal_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventory_stocks` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity_on_hand` int NOT NULL DEFAULT '0',
  `quantity_reserved` int NOT NULL DEFAULT '0',
  `quantity_available` int NOT NULL DEFAULT '0',
  `minimum_quantity` int NOT NULL DEFAULT '0',
  `maximum_quantity` int DEFAULT NULL,
  `reorder_point` int NOT NULL DEFAULT '0',
  `reorder_quantity` int NOT NULL DEFAULT '0',
  `max_stock_level` int DEFAULT NULL,
  `unit_cost` decimal(15,2) DEFAULT NULL,
  `bin_location` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aisle` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reservation_expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_stocks_warehouse_id_asset_type_id_unique` (`warehouse_id`,`asset_type_id`),
  KEY `inventory_stocks_asset_type_id_foreign` (`asset_type_id`),
  CONSTRAINT `inventory_stocks_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inventory_stocks_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_available_quantity` CHECK ((`quantity_available` >= 0)),
  CONSTRAINT `chk_inventory_quantity` CHECK ((`quantity_on_hand` >= 0)),
  CONSTRAINT `chk_max_qty` CHECK (((`maximum_quantity` is null) or (`maximum_quantity` >= `minimum_quantity`))),
  CONSTRAINT `chk_min_qty` CHECK ((`minimum_quantity` >= 0)),
  CONSTRAINT `chk_reorder_point` CHECK ((`reorder_point` >= 0)),
  CONSTRAINT `chk_reorder_qty` CHECK ((`reorder_quantity` >= 0)),
  CONSTRAINT `chk_reserved_quantity` CHECK (((`quantity_reserved` >= 0) and (`quantity_reserved` <= `quantity_on_hand`)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventory_transactions` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_type` enum('receive','issue','transfer','return','adjustment_add','adjustment_subtract','write_off','reservation','reservation_release') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `quantity_before` int NOT NULL,
  `quantity_after` int NOT NULL,
  `from_warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `procurement_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `transaction_data` json DEFAULT NULL,
  `performed_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_transactions_from_warehouse_id_foreign` (`from_warehouse_id`),
  KEY `inventory_transactions_to_warehouse_id_foreign` (`to_warehouse_id`),
  KEY `inventory_transactions_asset_id_foreign` (`asset_id`),
  KEY `inventory_transactions_work_order_id_foreign` (`work_order_id`),
  KEY `inventory_transactions_warehouse_id_transaction_type_index` (`warehouse_id`,`transaction_type`),
  KEY `inventory_transactions_transaction_at_index` (`transaction_at`),
  KEY `inventory_transactions_performed_by_foreign` (`performed_by`),
  KEY `inventory_transactions_asset_type_id_foreign` (`asset_type_id`),
  KEY `inventory_transactions_transfer_id_foreign` (`transfer_id`),
  CONSTRAINT `inventory_transactions_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inventory_transactions_from_warehouse_id_foreign` FOREIGN KEY (`from_warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_to_warehouse_id_foreign` FOREIGN KEY (`to_warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_transfer_id_foreign` FOREIGN KEY (`transfer_id`) REFERENCES `inventory_transfers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inventory_transactions_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventory_transfers` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `received_quantity` int DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requested_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `tracking_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expected_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `transfer_cost` decimal(15,2) DEFAULT NULL,
  `carrier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `is_reconciled` tinyint(1) NOT NULL DEFAULT '0',
  `reconciled_at` timestamp NULL DEFAULT NULL,
  `reconciled_by` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reconciliation_notes` text COLLATE utf8mb4_unicode_ci,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `chain_of_custody` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_transfers_from_warehouse_id_foreign` (`from_warehouse_id`),
  KEY `inventory_transfers_to_warehouse_id_foreign` (`to_warehouse_id`),
  KEY `inventory_transfers_asset_type_id_foreign` (`asset_type_id`),
  KEY `inventory_transfers_requested_by_foreign` (`requested_by`),
  KEY `inventory_transfers_approved_by_foreign` (`approved_by`),
  KEY `inventory_transfers_received_by_foreign` (`received_by`),
  KEY `inventory_transfers_status_index` (`status`),
  KEY `inventory_transfers_reconciled_by_foreign` (`reconciled_by`),
  KEY `inventory_transfers_is_reconciled_index` (`is_reconciled`),
  CONSTRAINT `inventory_transfers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transfers_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`),
  CONSTRAINT `inventory_transfers_from_warehouse_id_foreign` FOREIGN KEY (`from_warehouse_id`) REFERENCES `inventory_warehouses` (`id`),
  CONSTRAINT `inventory_transfers_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transfers_reconciled_by_foreign` FOREIGN KEY (`reconciled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transfers_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`),
  CONSTRAINT `inventory_transfers_to_warehouse_id_foreign` FOREIGN KEY (`to_warehouse_id`) REFERENCES `inventory_warehouses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventory_warehouses` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('main','satellite','staging','repair','quarantine') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` json DEFAULT NULL,
  `contact_info` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_warehouses_code_unique` (`code`),
  KEY `inventory_warehouses_location_id_foreign` (`location_id`),
  CONSTRAINT `inventory_warehouses_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=212 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `license_allocations` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allocated_at` date NOT NULL,
  `revoked_at` date DEFAULT NULL,
  `status` enum('active','revoked','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `license_allocations_asset_id_foreign` (`asset_id`),
  KEY `license_allocations_user_id_foreign` (`user_id`),
  KEY `license_allocations_license_id_foreign` (`license_id`),
  CONSTRAINT `license_allocations_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `license_allocations_license_id_foreign` FOREIGN KEY (`license_id`) REFERENCES `software_licenses` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `license_allocations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `locations` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('headquarters','data_center','regional_office','cell_tower','exchange','warehouse','customer_site','pop') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regional_office',
  `address_line_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USA',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `contact_info` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_code_unique` (`code`),
  KEY `locations_parent_location_id_type_index` (`parent_location_id`,`type`),
  CONSTRAINT `locations_parent_location_id_foreign` FOREIGN KEY (`parent_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `maintenance_parts` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `maintenance_record_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `maintenance_parts_maintenance_record_id_foreign` (`maintenance_record_id`),
  CONSTRAINT `maintenance_parts_maintenance_record_id_foreign` FOREIGN KEY (`maintenance_record_id`) REFERENCES `maintenance_records` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_mp_quantity` CHECK ((`quantity` > 0)),
  CONSTRAINT `chk_mp_total_cost` CHECK ((`total_cost` >= 0)),
  CONSTRAINT `chk_mp_unit_cost` CHECK ((`unit_cost` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `maintenance_records` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('preventive','corrective','emergency','predictive','inspection','calibration','firmware_update') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('scheduled','in_progress','completed','deferred','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `findings` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `actions_taken` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `costs` json DEFAULT NULL,
  `total_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `performed_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `downtime_minutes` int NOT NULL DEFAULT '0',
  `checklist_results` json DEFAULT NULL,
  `attachments` json DEFAULT NULL,
  `next_maintenance_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `maintenance_records_work_order_id_foreign` (`work_order_id`),
  KEY `maintenance_records_vendor_id_foreign` (`vendor_id`),
  KEY `maintenance_records_performed_by_foreign` (`performed_by`),
  KEY `maintenance_records_asset_id_foreign` (`asset_id`),
  CONSTRAINT `maintenance_records_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `maintenance_records_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `maintenance_records_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `maintenance_records_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `procurement_items` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `procurement_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity_ordered` int NOT NULL,
  `quantity_received` int NOT NULL DEFAULT '0',
  `unit_cost` decimal(15,2) NOT NULL,
  `total_cost` decimal(15,2) NOT NULL,
  `specifications` json DEFAULT NULL,
  `requested_for_department_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_for_location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','partially_received','received','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `procurement_items_procurement_order_id_foreign` (`procurement_order_id`),
  KEY `procurement_items_requested_for_department_id_foreign` (`requested_for_department_id`),
  KEY `procurement_items_requested_for_location_id_foreign` (`requested_for_location_id`),
  KEY `procurement_items_asset_type_id_foreign` (`asset_type_id`),
  CONSTRAINT `procurement_items_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `procurement_items_procurement_order_id_foreign` FOREIGN KEY (`procurement_order_id`) REFERENCES `procurement_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `procurement_items_requested_for_department_id_foreign` FOREIGN KEY (`requested_for_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procurement_items_requested_for_location_id_foreign` FOREIGN KEY (`requested_for_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `procurement_orders` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('purchase') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','approved','ordered','partially_received','received','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `order_date` date DEFAULT NULL,
  `expected_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `payment_terms` json DEFAULT NULL,
  `shipping_info` json DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `approval_history` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `procurement_orders_order_number_unique` (`order_number`),
  KEY `procurement_orders_vendor_id_foreign` (`vendor_id`),
  KEY `procurement_orders_requested_by_foreign` (`requested_by`),
  KEY `procurement_orders_approved_by_foreign` (`approved_by`),
  KEY `procurement_orders_default_warehouse_id_foreign` (`default_warehouse_id`),
  CONSTRAINT `procurement_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procurement_orders_default_warehouse_id_foreign` FOREIGN KEY (`default_warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procurement_orders_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procurement_orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_po_shipping` CHECK ((`shipping_cost` >= 0)),
  CONSTRAINT `chk_po_subtotal` CHECK ((`subtotal` >= 0)),
  CONSTRAINT `chk_po_tax` CHECK ((`tax_amount` >= 0)),
  CONSTRAINT `chk_po_total` CHECK ((`total_cost` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sla_definitions` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicable_to` enum('asset','work_order','service') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criticality` enum('critical','high','medium','low') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `response_time_minutes` int NOT NULL,
  `resolution_time_minutes` int NOT NULL,
  `uptime_percentage_target` int DEFAULT NULL,
  `escalation_rules` json DEFAULT NULL,
  `notification_rules` json DEFAULT NULL,
  `penalty_terms` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `software_licenses` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_key` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `software_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('perpetual','subscription','volume','site','enterprise','oem','open_source','trial') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `renewal_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `support_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `termination_notice_days` int DEFAULT NULL,
  `total_seats` int NOT NULL DEFAULT '1',
  `used_seats` int NOT NULL DEFAULT '0',
  `purchase_date` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `cost_per_seat` decimal(15,2) DEFAULT NULL,
  `total_cost` decimal(15,2) DEFAULT NULL,
  `status` enum('active','expired','suspended','revoked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `software_licenses_vendor_id_foreign` (`vendor_id`),
  KEY `software_licenses_expiry_date_index` (`expiry_date`),
  CONSTRAINT `software_licenses_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_notice_days` CHECK (((`termination_notice_days` is null) or (`termination_notice_days` >= 0))),
  CONSTRAINT `chk_total_seats` CHECK ((`total_seats` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stock_take_items` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_take_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `inventory_stock_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expected_quantity` int NOT NULL,
  `counted_quantity` int DEFAULT NULL,
  `variance` int DEFAULT NULL,
  `status` enum('pending','counted','approved','adjusted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `counted_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `counted_at` timestamp NULL DEFAULT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_take_items_stock_take_id_asset_type_id_warehouse_id_unique` (`stock_take_id`,`asset_type_id`,`warehouse_id`),
  KEY `stock_take_items_inventory_stock_id_foreign` (`inventory_stock_id`),
  KEY `stock_take_items_asset_type_id_foreign` (`asset_type_id`),
  KEY `stock_take_items_warehouse_id_foreign` (`warehouse_id`),
  KEY `stock_take_items_counted_by_foreign` (`counted_by`),
  KEY `stock_take_items_approved_by_foreign` (`approved_by`),
  KEY `stock_take_items_status_index` (`status`),
  CONSTRAINT `stock_take_items_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_take_items_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`),
  CONSTRAINT `stock_take_items_counted_by_foreign` FOREIGN KEY (`counted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_take_items_inventory_stock_id_foreign` FOREIGN KEY (`inventory_stock_id`) REFERENCES `inventory_stocks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_take_items_stock_take_id_foreign` FOREIGN KEY (`stock_take_id`) REFERENCES `stock_takes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_take_items_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `inventory_warehouses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stock_takes` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('full','cycle','spot') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cycle',
  `status` enum('planned','in_progress','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `warehouse_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asset_type_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scheduled_date` date NOT NULL,
  `started_at` date DEFAULT NULL,
  `completed_at` date DEFAULT NULL,
  `assigned_to` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_takes_warehouse_id_foreign` (`warehouse_id`),
  KEY `stock_takes_asset_type_id_foreign` (`asset_type_id`),
  KEY `stock_takes_assigned_to_foreign` (`assigned_to`),
  CONSTRAINT `stock_takes_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_takes_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_takes_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `inventory_warehouses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `taggables` (
  `tag_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `taggable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `taggable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `taggables_tag_id_taggable_id_taggable_type_unique` (`tag_id`,`taggable_id`,`taggable_type`),
  KEY `taggables_taggable_type_taggable_id_index` (`taggable_type`,`taggable_id`),
  CONSTRAINT `taggables_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tags` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UTC',
  `preferences` json DEFAULT NULL,
  `default_location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_default_location_id_foreign` (`default_location_id`),
  CONSTRAINT `users_default_location_id_foreign` FOREIGN KEY (`default_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vendors` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tax_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_tier` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'standard',
  `address` json DEFAULT NULL,
  `contact_info` json DEFAULT NULL,
  `contract_details` json DEFAULT NULL,
  `contract_start_date` date DEFAULT NULL,
  `contract_end_date` date DEFAULT NULL,
  `contract_value` decimal(15,2) DEFAULT NULL,
  `performance_rating` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendors_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `warranties` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('manufacturer','extended','third_party','in_house') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `coverage_level` enum('full','partial','parts_only','labor_only') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `duration_months` int NOT NULL,
  `cost` decimal(15,2) DEFAULT NULL,
  `terms` json DEFAULT NULL,
  `covered_components` json DEFAULT NULL,
  `exclusions` json DEFAULT NULL,
  `support_contact` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `support_phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `support_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','expired','voided','claimed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `claim_history` json DEFAULT NULL,
  `auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warranties_warranty_number_unique` (`warranty_number`),
  KEY `warranties_vendor_id_foreign` (`vendor_id`),
  KEY `warranties_asset_id_foreign` (`asset_id`),
  KEY `warranties_end_date_index` (`end_date`),
  CONSTRAINT `warranties_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `warranties_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_order_tasks` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','in_progress','completed','skipped','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `assigned_to` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `estimated_minutes` int DEFAULT NULL,
  `actual_minutes` int DEFAULT NULL,
  `checklist` json DEFAULT NULL,
  `task_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_order_tasks_work_order_id_foreign` (`work_order_id`),
  CONSTRAINT `work_order_tasks_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_orders` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` enum('incident','problem','change','release','maintenance','installation','decommission','audit') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','approved','in_progress','on_hold','completed','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('p1','p2','p3','p4') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'p3',
  `impact` enum('high','medium','low') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `urgency` enum('high','medium','low') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `asset_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_to` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `due_at` timestamp NULL DEFAULT NULL,
  `sla_response_by` timestamp NULL DEFAULT NULL,
  `sla_resolve_by` timestamp NULL DEFAULT NULL,
  `estimated_cost` decimal(15,2) DEFAULT NULL,
  `actual_cost` decimal(15,2) DEFAULT NULL,
  `affected_services` json DEFAULT NULL,
  `change_plan` json DEFAULT NULL,
  `rollback_plan` json DEFAULT NULL,
  `testing_plan` json DEFAULT NULL,
  `implementation_notes` json DEFAULT NULL,
  `approval_chain` json DEFAULT NULL,
  `custom_fields` json DEFAULT NULL,
  `parent_work_order_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_recurring` tinyint(1) NOT NULL DEFAULT '0',
  `recurrence_pattern` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `work_orders_work_order_number_unique` (`work_order_number`),
  KEY `work_orders_asset_id_foreign` (`asset_id`),
  KEY `work_orders_location_id_foreign` (`location_id`),
  KEY `work_orders_department_id_foreign` (`department_id`),
  KEY `work_orders_parent_work_order_id_foreign` (`parent_work_order_id`),
  KEY `work_orders_type_index` (`type`),
  KEY `work_orders_status_index` (`status`),
  KEY `work_orders_priority_index` (`priority`),
  KEY `work_orders_requested_by_foreign` (`requested_by`),
  KEY `work_orders_assigned_to_foreign` (`assigned_to`),
  KEY `work_orders_approved_by_foreign` (`approved_by`),
  KEY `work_orders_due_at_index` (`due_at`),
  KEY `work_orders_status_priority_index` (`status`,`priority`),
  CONSTRAINT `work_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_parent_work_order_id_foreign` FOREIGN KEY (`parent_work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES 
(874, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-12 15:08:50', '2026-06-12 15:08:50'),
(875, 'Resource', 'Tag Created by Admin User', 'App\\Models\\Tag', 'Created', '019ebb6a-c112-70be-aa16-31e0b47f965c', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ebb6a-c112-70be-aa16-31e0b47f965c", "name": "Test Tag", "slug": "test-tag", "type": "Tyype", "color": "#e83535", "created_at": "2026-06-12 15:09:56", "description": null}}', NULL, '2026-06-12 15:09:56', '2026-06-12 15:09:56'),
(876, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-677b-720b-957d-30d675816c64', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 20, "quantity_available": 15}, "attributes": {"quantity_on_hand": 22, "quantity_available": 17}}', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
(877, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019ebb88-00b6-7073-bfd7-09ce73382813', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ebb88-00b6-7073-bfd7-09ce73382813", "reason": "Movement", "quantity": 2, "created_at": "2026-06-12 15:41:53", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "quantity_after": 22, "transaction_at": "2026-06-12 15:41:53", "quantity_before": 20, "reference_number": "1001", "transaction_type": "receive"}}', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
(878, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
(879, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
(880, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-677b-720b-957d-30d675816c64', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 22, "quantity_available": 17}, "attributes": {"quantity_on_hand": 20, "quantity_available": 15}}', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
(881, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019ebb89-ccfe-70ac-9492-f2a3d80d395f', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ebb89-ccfe-70ac-9492-f2a3d80d395f", "reason": "Movement", "quantity": 2, "created_at": "2026-06-12 15:43:50", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "quantity_after": 20, "transaction_at": "2026-06-12 15:43:50", "quantity_before": 22, "transaction_type": "issue"}}', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
(882, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
(883, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
(884, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-12 20:51:48', '2026-06-12 20:51:48'),
(885, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-13 11:46:45', '2026-06-13 11:46:45'),
(886, 'Resource', 'Asset Created by Admin User', 'App\\Models\\V1\\Asset', 'Created', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec0c3-d67b-739b-9f83-4e3e98a30893", "name": "Finance Manager PR-5560", "status": "in_use", "asset_tag": "AST-2026-0001", "ownership": "owned", "vendor_id": null, "created_at": "2026-06-13 16:05:20", "category_id": "019e79ac-e9fb-709e-bfeb-8161f98f14cb", "description": null, "location_id": null, "asset_type_id": "019e79af-4c60-71a6-94ab-e10f53f15c5f", "purchase_cost": 35000, "purchase_date": null, "salvage_value": null, "deployment_date": null, "lifecycle_phase": "operation", "useful_life_months": 24, "depreciation_method": "straight_line"}}', NULL, '2026-06-13 16:05:20', '2026-06-13 16:05:20'),
(887, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"ownership": "owned", "vendor_id": null, "location_id": null, "purchase_cost": "35000.00"}, "attributes": {"ownership": "owned", "vendor_id": "019e1d6b-61fe-70a8-b866-c2392312bbe5", "location_id": "019e1d6b-61d0-73b6-9d54-29fd39668ab6", "purchase_cost": 35000}}', NULL, '2026-06-13 16:06:27', '2026-06-13 16:06:27'),
(888, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-13 20:31:52', '2026-06-13 20:31:52'),
(889, 'Resource', 'Warranty Created by Admin User', 'App\\Models\\V1\\Warranty', 'Created', '019ec1b8-ffd1-7212-8f1c-aa16b4c63394', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec1b8-ffd1-7212-8f1c-aa16b4c63394", "cost": null, "type": "manufacturer", "terms": "[]", "status": "active", "asset_id": "019e3c51-30f4-70f4-a45d-3637111a6c30", "end_date": "2026-10-01 00:00:00", "vendor_id": "019e1d6b-61fe-70a8-b866-c2392312bbe5", "auto_renew": false, "created_at": "2026-06-13 20:33:07", "exclusions": "[]", "start_date": "2025-10-01 00:00:00", "claim_history": "[{\\"date\\":null,\\"description\\":null,\\"status\\":null}]", "support_email": null, "support_phone": null, "coverage_level": "partial", "duration_months": 12, "support_contact": null, "warranty_number": "WAR-2026-0002", "covered_components": "[]"}}', NULL, '2026-06-13 20:33:07', '2026-06-13 20:33:07'),
(890, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-677b-720b-957d-30d675816c64', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 20, "quantity_available": 15}, "attributes": {"quantity_on_hand": 27, "quantity_available": 22}}', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
(891, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019ec240-117e-7045-8057-d81213dfd5a8', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec240-117e-7045-8057-d81213dfd5a8", "reason": "Movement", "quantity": 7, "created_at": "2026-06-13 23:00:39", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "quantity_after": 27, "transaction_at": "2026-06-13 23:00:39", "quantity_before": 20, "reference_number": "TR-01321", "transaction_type": "receive"}}', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
(892, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
(893, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
(894, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 12:09:33', '2026-06-14 12:09:33'),
(895, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 15:58:05', '2026-06-14 15:58:05'),
(896, 'Access', 'Admin User logged out', NULL, 'Logout', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 16:01:45', '2026-06-14 16:01:45'),
(897, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 17:10:00', '2026-06-14 17:10:00'),
(898, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-677b-720b-957d-30d675816c64', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"metadata": null, "reorder_point": 5}, "attributes": {"metadata": "[]", "reorder_point": 30}}', NULL, '2026-06-14 17:11:26', '2026-06-14 17:11:26'),
(899, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "in_use", "ownership": "owned", "purchase_cost": "35000.00"}, "attributes": {"status": "in_storage", "ownership": "owned", "purchase_cost": 35000}}', NULL, '2026-06-14 17:12:34', '2026-06-14 17:12:34'),
(900, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"ownership": "owned", "purchase_cost": "35000.00", "salvage_value": null}, "attributes": {"ownership": "owned", "purchase_cost": 35000, "salvage_value": 10000}}', NULL, '2026-06-14 17:18:24', '2026-06-14 17:18:24'),
(901, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"ownership": "owned", "purchase_cost": "35000.00", "purchase_date": null, "salvage_value": "10000.00", "deployment_date": null}, "attributes": {"ownership": "owned", "purchase_cost": 35000, "purchase_date": "2026-05-14 00:00:00", "salvage_value": 10000, "deployment_date": "2026-06-13 00:00:00"}}', NULL, '2026-06-14 17:18:58', '2026-06-14 17:18:58'),
(902, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019e79b5-d895-73dd-8570-ececfa4586ed', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"ownership": "owned", "purchase_cost": null, "purchase_date": null, "salvage_value": null, "deployment_date": null, "useful_life_months": null, "depreciation_method": null}, "attributes": {"ownership": "owned", "purchase_cost": 45000, "purchase_date": "2026-04-14 00:00:00", "salvage_value": 15000, "deployment_date": "2026-06-10 00:00:00", "useful_life_months": 24, "depreciation_method": "straight_line"}}', NULL, '2026-06-14 17:19:46', '2026-06-14 17:19:46'),
(903, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(904, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(905, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(906, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(907, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(908, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(909, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(910, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(911, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(912, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(913, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
(914, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 17:56:40', '2026-06-14 17:56:40'),
(918, 'Resource', 'Asset Assignment Created by Admin User', 'App\\Models\\V1\\AssetAssignment', 'Created', '019ec68c-50f3-70b0-a225-191ce4d43550', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec68c-50f3-70b0-a225-191ce4d43550", "asset_id": "019ec0c3-d67b-739b-9f83-4e3e98a30893", "is_active": true, "created_at": "2026-06-14 19:02:25", "assigned_at": "2026-06-14 19:02:25", "assignable_id": "019e1d6b-66cd-70f3-aeb0-0f7d10ca424d", "assignable_type": "App\\\\Models\\\\User", "assignment_type": "App\\\\Models\\\\User", "assignment_conditions": "{\\"notes\\":\\"Assigned to Network Engineer\\"}"}}', NULL, '2026-06-14 19:02:25', '2026-06-14 19:02:25'),
(919, 'Resource', 'Asset Lifecycle Event Created by Admin User', 'App\\Models\\V1\\AssetLifecycleEvent', 'Created', '019ec68c-50f8-71c8-9fe3-a40f1e6df264', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec68c-50f8-71c8-9fe3-a40f1e6df264", "asset_id": "019ec0c3-d67b-739b-9f83-4e3e98a30893", "event_at": "2026-06-14 19:02:25", "created_at": "2026-06-14 19:02:25", "event_data": "{\\"assignment_type\\":\\"App\\\\\\\\Models\\\\\\\\User\\",\\"assignable_name\\":\\"Network Engineer\\",\\"assigned_by\\":\\"Admin User\\",\\"notes\\":\\"Assigned to Network Engineer\\"}", "event_type": "assignment", "description": "Asset assigned to App\\\\Models\\\\User: Network Engineer", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "performed_by_name": "Admin User"}}', NULL, '2026-06-14 19:02:25', '2026-06-14 19:02:25'),
(920, 'Resource', 'Asset Lifecycle Event Created by Admin User', 'App\\Models\\V1\\AssetLifecycleEvent', 'Created', '019ec69a-5778-7372-81f6-b1d8276aa4f7', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec69a-5778-7372-81f6-b1d8276aa4f7", "asset_id": "019e79b5-d895-73dd-8570-ececfa4586ed", "event_at": "2026-06-14 19:17:44", "to_phase": "operation", "to_status": "deployed", "created_at": "2026-06-14 19:17:44", "event_type": "status_change", "from_phase": "operation", "description": "Changed status from draft to deployed for testing purpose", "from_status": "draft", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "performed_by_name": "Admin User"}}', NULL, '2026-06-14 19:17:44', '2026-06-14 19:17:44'),
(921, 'Resource', 'Asset Lifecycle Event Created by Admin User', 'App\\Models\\V1\\AssetLifecycleEvent', 'Created', '019ec69a-577c-7147-b082-fb0625fe3546', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec69a-577c-7147-b082-fb0625fe3546", "asset_id": "019e79b5-d895-73dd-8570-ececfa4586ed", "event_at": "2026-06-14 19:17:44", "to_phase": "deployment", "created_at": "2026-06-14 19:17:44", "event_type": "phase_change", "from_phase": "operation", "description": "Changed status from draft to deployed for testing purpose", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "performed_by_name": "Admin User"}}', NULL, '2026-06-14 19:17:44', '2026-06-14 19:17:44'),
(922, 'Resource', 'Asset Lifecycle Event Created by Admin User', 'App\\Models\\V1\\AssetLifecycleEvent', 'Created', '019ec69b-21cd-70a7-b2c5-d44afca75b79', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec69b-21cd-70a7-b2c5-d44afca75b79", "asset_id": "019e79b5-d895-73dd-8570-ececfa4586ed", "event_at": "2026-06-14 19:18:36", "to_phase": "deployment", "to_status": "in_storage", "created_at": "2026-06-14 19:18:36", "event_type": "status_change", "from_phase": "deployment", "from_status": "deployed", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "performed_by_name": "Admin User"}}', NULL, '2026-06-14 19:18:36', '2026-06-14 19:18:36'),
(924, 'Resource', 'Asset Assignment Created by Admin User', 'App\\Models\\V1\\AssetAssignment', 'Created', '019ec69b-c9f1-72a0-8f6f-d7012649a78a', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec69b-c9f1-72a0-8f6f-d7012649a78a", "asset_id": "019e79b5-d895-73dd-8570-ececfa4586ed", "is_active": true, "created_at": "2026-06-14 19:19:19", "assigned_at": "2026-06-14 19:19:19", "assignable_id": "019e1d6b-61eb-731b-908b-51876779335a", "assignable_type": "App\\\\Models\\\\V1\\\\Department", "assignment_type": "App\\\\Models\\\\V1\\\\Department", "assignment_conditions": "{\\"notes\\":\\"Assigned to development team.\\"}"}}', NULL, '2026-06-14 19:19:19', '2026-06-14 19:19:19'),
(925, 'Resource', 'Asset Updated by Admin User', 'App\\Models\\V1\\Asset', 'Updated', '019e79b5-d895-73dd-8570-ececfa4586ed', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "in_storage"}, "attributes": {"status": "in_use"}}', NULL, '2026-06-14 19:19:19', '2026-06-14 19:19:19'),
(926, 'Resource', 'Asset Lifecycle Event Created by Admin User', 'App\\Models\\V1\\AssetLifecycleEvent', 'Created', '019ec69b-c9f8-72bb-9eb6-4cffa543a1ca', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec69b-c9f8-72bb-9eb6-4cffa543a1ca", "asset_id": "019e79b5-d895-73dd-8570-ececfa4586ed", "event_at": "2026-06-14 19:19:19", "created_at": "2026-06-14 19:19:19", "event_data": "{\\"assignment_type\\":\\"App\\\\\\\\Models\\\\\\\\V1\\\\\\\\Department\\",\\"assignable_name\\":\\"Software Development\\",\\"assigned_by\\":\\"Admin User\\",\\"notes\\":\\"Assigned to development team.\\"}", "event_type": "assignment", "description": "Asset assigned to App\\\\Models\\\\V1\\\\Department: Software Development", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "performed_by_name": "Admin User"}}', NULL, '2026-06-14 19:19:19', '2026-06-14 19:19:19'),
(927, 'Access', 'Admin User logged out', NULL, 'Logout', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 19:35:05', '2026-06-14 19:35:05'),
(928, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-14 19:35:58', '2026-06-14 19:35:58'),
(929, 'Resource', 'Asset Transfer Created by Admin User', 'App\\Models\\V1\\AssetTransfer', 'Created', '019ec78f-6876-7104-b30e-ecdf440c2524', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec78f-6876-7104-b30e-ecdf440c2524", "reason": "Testing for approval", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "created_at": "2026-06-14 23:45:24", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "to_location_id": "019e1d6b-61d7-7020-bcf5-2dba4dd8f08f", "tracking_number": "345ASDF", "transfer_method": "Shipment", "from_location_id": "019e1d6b-61d0-73b6-9d54-29fd39668ab6"}}', NULL, '2026-06-14 23:45:24', '2026-06-14 23:45:24'),
(930, 'Resource', 'Asset Transfer Updated by Admin User', 'App\\Models\\V1\\AssetTransfer', 'Updated', '019ec78f-6876-7104-b30e-ecdf440c2524', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"status": "pending", "expected_transfer_date": "2026-06-17 23:45:24"}}', NULL, '2026-06-14 23:45:24', '2026-06-14 23:45:24'),
(931, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-14 23:45:27', '2026-06-14 23:45:27'),
(932, 'Resource', 'Inventory Transfer Created by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Created', '019ec7bb-2f83-7147-a090-2d248f5ec535', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7bb-2f83-7147-a090-2d248f5ec535", "reason": "Testing", "carrier": "Shipper", "quantity": 2, "created_at": "2026-06-15 00:33:13", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "transfer_cost": null, "to_warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "tracking_number": "234sdfasf", "from_warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1"}}', NULL, '2026-06-15 00:33:13', '2026-06-15 00:33:13'),
(933, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ec7bb-2f83-7147-a090-2d248f5ec535', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "pending", "approved_at": null, "approved_by": null}, "attributes": {"status": "approved", "approved_at": "2026-06-15 00:40:58", "approved_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}}', NULL, '2026-06-15 00:40:58', '2026-06-15 00:40:58'),
(934, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 00:42:06', '2026-06-15 00:42:06'),
(935, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ec7bb-2f83-7147-a090-2d248f5ec535', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"expected_delivery_date": null}, "attributes": {"expected_delivery_date": "2026-06-20 00:00:00"}}', NULL, '2026-06-15 00:52:06', '2026-06-15 00:52:06'),
(951, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-677b-720b-957d-30d675816c64', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 27, "quantity_available": 24}, "attributes": {"quantity_on_hand": 25, "quantity_available": 22}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(952, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019ec7e3-2302-72e2-9df2-df8d09532279', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7e3-2302-72e2-9df2-df8d09532279", "reason": "Transfer to warehouse Data Center Spares", "quantity": 2, "created_at": "2026-06-15 01:16:52", "transfer_id": "019ec7bb-2f83-7147-a090-2d248f5ec535", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "quantity_after": 25, "transaction_at": "2026-06-15 01:16:52", "quantity_before": 27, "transaction_type": "issue"}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(953, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(954, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(955, 'Resource', 'Alert Created by Admin User', 'App\\Models\\V1\\Alert', 'Created', '019ec7e3-230d-72ca-bb56-900d4d05f1d0', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7e3-230d-72ca-bb56-900d4d05f1d0", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-15 01:16:52", "triggered_at": "2026-06-15 01:16:52"}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(956, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(957, 'Resource', 'Alert Created by Admin User', 'App\\Models\\V1\\Alert', 'Created', '019ec7e3-2313-7067-a0a6-e7eed65d5720', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7e3-2313-7067-a0a6-e7eed65d5720", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-15 01:16:52", "triggered_at": "2026-06-15 01:16:52"}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(958, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(959, 'Resource', 'Inventory Stock Created by Admin User', 'App\\Models\\V1\\InventoryStock', 'Created', '019ec7e3-2318-7296-90de-1be91b047346', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7e3-2318-7296-90de-1be91b047346", "unit_cost": "1500.00", "created_at": "2026-06-15 01:16:52", "warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "reorder_point": 0, "quantity_on_hand": 0, "reorder_quantity": 0, "quantity_reserved": 0, "quantity_available": 0}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(960, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019ec7e3-2318-7296-90de-1be91b047346', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 0, "quantity_available": 0}, "attributes": {"quantity_on_hand": 2, "quantity_available": 2}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(961, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019ec7e3-231d-73d3-994d-c65bdc698dde', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ec7e3-231d-73d3-994d-c65bdc698dde", "reason": "Transfer from warehouse Main Warehouse", "quantity": 2, "created_at": "2026-06-15 01:16:52", "transfer_id": "019ec7bb-2f83-7147-a090-2d248f5ec535", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "quantity_after": 2, "transaction_at": "2026-06-15 01:16:52", "quantity_before": 0, "transaction_type": "receive"}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(962, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(963, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(964, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ec7bb-2f83-7147-a090-2d248f5ec535', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "in_transit", "received_at": null, "received_by": null, "actual_delivery_date": null}, "attributes": {"status": "completed", "received_at": "2026-06-15 01:16:52", "received_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "actual_delivery_date": "2026-06-15 01:16:52"}}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
(965, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-15 01:16:53', '2026-06-15 01:16:53'),
(966, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-15 10:06:38', '2026-06-15 10:06:38'),
(967, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-15 23:21:06', '2026-06-15 23:21:06'),
(968, 'Resource', 'Inventory Transfer Created by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Created', '019ecca5-38c5-7101-840b-5aa6d834a383', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ecca5-38c5-7101-840b-5aa6d834a383", "reason": "asdfasdfads", "status": "pending", "carrier": null, "quantity": 1, "created_at": "2026-06-15 23:27:20", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "transfer_cost": null, "to_warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "tracking_number": null, "from_warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "expected_delivery_date": "2026-06-16 00:00:00"}}', NULL, '2026-06-15 23:27:20', '2026-06-15 23:27:20'),
(969, 'Resource', 'Inventory Transfer Created by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Created', '019ecca5-38d4-72c5-a082-007934c31ec8', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ecca5-38d4-72c5-a082-007934c31ec8", "reason": "asdfasdfads", "status": "pending", "carrier": null, "quantity": 2, "created_at": "2026-06-15 23:27:20", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "transfer_cost": null, "to_warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "tracking_number": null, "from_warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "expected_delivery_date": "2026-06-16 00:00:00"}}', NULL, '2026-06-15 23:27:20', '2026-06-15 23:27:20'),
(970, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-16 11:41:02', '2026-06-16 11:41:02'),
(971, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-16 14:36:04', '2026-06-16 14:36:04'),
(972, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ecca5-38c5-7101-840b-5aa6d834a383', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "pending", "approved_at": null, "approved_by": null}, "attributes": {"status": "approved", "approved_at": "2026-06-16 14:46:44", "approved_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}}', NULL, '2026-06-16 14:46:44', '2026-06-16 14:46:44'),
(973, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-16 14:46:44', '2026-06-16 14:46:44'),
(974, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ec7bb-2f83-7147-a090-2d248f5ec535', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"is_reconciled": false, "reconciled_at": null, "reconciled_by": null, "received_quantity": null, "reconciliation_notes": null}, "attributes": {"is_reconciled": true, "reconciled_at": "2026-06-16 15:17:43", "reconciled_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "received_quantity": 2, "reconciliation_notes": "Testing"}}', NULL, '2026-06-16 15:17:43', '2026-06-16 15:17:43'),
(975, 'Resource', 'Backup Schedule Created by Admin User', 'App\\Models\\V1\\BackupSchedule', 'Created', '019ed09c-0c27-7106-9583-dc88948cdaf8', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019ed09c-0c27-7106-9583-dc88948cdaf8", "name": "Test Backup", "type": "full", "status": "active", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "frequency": "daily", "created_at": "2026-06-16 17:55:48", "custom_cron": null, "scheduled_time": "02:00:00", "retention_policy": "30_days", "storage_location": null, "encryption_method": null}}', NULL, '2026-06-16 17:55:48', '2026-06-16 17:55:48'),
(976, 'Resource', 'Alert Created', 'App\\Models\\V1\\Alert', 'Created', '019ed1e9-85c9-739a-82c0-c927760c3253', NULL, NULL, '{"attributes": {"id": "019ed1e9-85c9-739a-82c0-c927760c3253", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-17 00:00:02", "triggered_at": "2026-06-17 00:00:02"}}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(977, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(978, 'Resource', 'Alert Created', 'App\\Models\\V1\\Alert', 'Created', '019ed1e9-85ff-70b3-9d39-7b87bae5172e', NULL, NULL, '{"attributes": {"id": "019ed1e9-85ff-70b3-9d39-7b87bae5172e", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-17 00:00:02", "triggered_at": "2026-06-17 00:00:02"}}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(979, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(980, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(981, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
(982, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-17 00:02:46', '2026-06-17 00:02:46'),
(983, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-17 16:44:39', '2026-06-17 16:44:39'),
(984, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-17 20:03:26', '2026-06-17 20:03:26'),
(985, 'Resource', 'Alert Created', 'App\\Models\\V1\\Alert', 'Created', '019ed70f-e3cb-72ff-98ca-7b19eb997d4f', NULL, NULL, '{"attributes": {"id": "019ed70f-e3cb-72ff-98ca-7b19eb997d4f", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-18 00:00:03", "triggered_at": "2026-06-18 00:00:03"}}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(986, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(987, 'Resource', 'Alert Created', 'App\\Models\\V1\\Alert', 'Created', '019ed70f-e401-727c-86fa-7678684dd8fb', NULL, NULL, '{"attributes": {"id": "019ed70f-e401-727c-86fa-7678684dd8fb", "title": "Low Stock Alert", "status": "active", "message": "Stock for Desktop Computer is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-06-18 00:00:03", "triggered_at": "2026-06-18 00:00:03"}}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(988, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(989, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(990, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
(991, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-18 08:31:36', '2026-06-18 08:31:36'),
(992, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-06-18 10:39:18', '2026-06-18 10:39:18'),
(993, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-19 01:15:56', '2026-06-19 01:15:56'),
(994, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-19 22:44:54', '2026-06-19 22:44:54'),
(995, 'Resource', 'Alert Updated by Admin User', 'App\\Models\\V1\\Alert', 'Updated', '019ed70f-e401-727c-86fa-7678684dd8fb', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "active", "acknowledged_at": null, "acknowledged_by": null}, "attributes": {"status": "acknowledged", "acknowledged_at": "2026-06-19 23:16:38", "acknowledged_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}}', NULL, '2026-06-19 23:16:38', '2026-06-19 23:16:38'),
(996, 'Resource', 'Alert Updated by Admin User', 'App\\Models\\V1\\Alert', 'Updated', '019ec7e3-230d-72ca-bb56-900d4d05f1d0', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "active", "acknowledged_at": null, "acknowledged_by": null}, "attributes": {"status": "acknowledged", "acknowledged_at": "2026-06-19 23:16:47", "acknowledged_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}}', NULL, '2026-06-19 23:16:47', '2026-06-19 23:16:47'),
(997, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-20 14:47:55', '2026-06-20 14:47:55'),
(998, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-20 21:42:24', '2026-06-20 21:42:24'),
(999, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-21 15:38:46', '2026-06-21 15:38:46'),
(1000, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-21 23:23:25', '2026-06-21 23:23:25'),
(1001, 'Resource', 'Warranty Updated by Admin User', 'App\\Models\\V1\\Warranty', 'Updated', '019e6a0d-9376-71c8-b439-a5bf08fcecc1', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"claim_history": [{"date": null, "status": null, "description": null}, {"date": "2026-05-29", "status": "claimed", "description": "Done"}], "coverage_level": "full", "covered_components": []}, "attributes": {"claim_history": "[{\\"date\\":null,\\"status\\":null,\\"description\\":null},{\\"date\\":\\"2026-05-29\\",\\"status\\":\\"approved\\",\\"description\\":\\"Done\\"}]", "coverage_level": "full", "covered_components": "[{\\"component\\":\\"Hard Disk (SSD NVMe)\\"}]"}}', NULL, '2026-06-21 23:31:59', '2026-06-21 23:31:59'),
(1002, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-23 18:26:18', '2026-06-23 18:26:18'),
(1003, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-23 22:01:42', '2026-06-23 22:01:42'),
(1004, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-24 00:59:14', '2026-06-24 00:59:14'),
(1005, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-24 01:10:17', '2026-06-24 01:10:17'),
(1006, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-24 09:43:09', '2026-06-24 09:43:09'),
(1007, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-25 12:27:56', '2026-06-25 12:27:56'),
(1008, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-25 20:47:16', '2026-06-25 20:47:16'),
(1009, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-25 23:51:19', '2026-06-25 23:51:19'),
(1010, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-26 12:00:59', '2026-06-26 12:00:59'),
(1011, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5e8f-73c0-9ff6-72eb777a4a22', NULL, NULL, '{"attributes": {"id": "019f02f5-5e8f-73c0-9ff6-72eb777a4a22", "name": "Power Supply 1", "model": "H750P-01", "status": "operational", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"installed_by\\":\\"Tech Team A\\",\\"rack\\":\\"R1\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "H750P", "install_date": "2024-02-05 00:00:00", "manufacturer": "Dell", "serial_number": "PSU-SRV001-01", "specifications": "{\\"wattage\\":750,\\"efficiency\\":\\"94%\\",\\"input_voltage\\":\\"100-240V\\"}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-05 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1012, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5ea9-70c9-99d5-4915f648e037', NULL, NULL, '{"attributes": {"id": "019f02f5-5ea9-70c9-99d5-4915f648e037", "name": "Power Supply 2", "model": "H750P-02", "status": "operational", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"installed_by\\":\\"Tech Team A\\",\\"rack\\":\\"R1\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "H750P", "install_date": "2024-02-05 00:00:00", "manufacturer": "Dell", "serial_number": "PSU-SRV001-02", "specifications": "{\\"wattage\\":750,\\"efficiency\\":\\"94%\\",\\"input_voltage\\":\\"100-240V\\"}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-05 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1013, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5eb1-7171-87e6-cd6aa21fb26a', NULL, NULL, '{"attributes": {"id": "019f02f5-5eb1-7171-87e6-cd6aa21fb26a", "name": "RAID Controller", "model": "MegaRAID 9560-16i", "status": "degraded", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"notes\\":\\"One drive is rebuilding\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "9560-16i", "install_date": "2024-02-07 00:00:00", "manufacturer": "Broadcom", "serial_number": "RAID-SRV001-01", "specifications": "{\\"interface\\":\\"PCIe 4.0 x8\\",\\"cache\\":\\"4GB\\",\\"supported_drives\\":16}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-07 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1014, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5eb8-7395-8914-4f4edb115029', NULL, NULL, '{"attributes": {"id": "019f02f5-5eb8-7395-8914-4f4edb115029", "name": "Network Line Card 1", "model": "C9300-48U", "status": "operational", "asset_id": "019e1d6b-6749-727f-ad3d-b86a53dbc1fe", "metadata": "{\\"slot\\":\\"A1\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "C9300-48U", "install_date": "2023-11-10 00:00:00", "manufacturer": "Cisco", "serial_number": "NC-SW001-01", "specifications": "{\\"ports\\":48,\\"port_speed\\":\\"1Gbps\\",\\"interface\\":\\"SFP+\\"}", "component_type_id": "019e1d6b-66e5-7388-9bd5-e06812ae0464", "warranty_end_date": "2026-11-10 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1015, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5ec2-707f-9cbc-bb1a0147e0fa', NULL, NULL, '{"attributes": {"id": "019f02f5-5ec2-707f-9cbc-bb1a0147e0fa", "name": "Memory Module", "model": "FURY Beast DDR5", "status": "operational", "asset_id": "019e1d6b-674e-736f-bdaf-9031663cfa6a", "metadata": "{\\"slot\\":\\"DIMM A1\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "KF552C40BB-32", "install_date": "2024-03-25 00:00:00", "manufacturer": "Kingston", "serial_number": "MEM-WS101-01", "specifications": "{\\"capacity\\":32,\\"capacity_unit\\":\\"GB\\",\\"speed\\":\\"5200MT\\\\/s\\",\\"type\\":\\"DDR5\\"}", "component_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "warranty_end_date": "2027-03-25 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1016, 'Resource', 'Asset Component Created', 'App\\Models\\V1\\AssetComponent', 'Created', '019f02f5-5ecc-730d-aa65-94eed91e751d', NULL, NULL, '{"attributes": {"id": "019f02f5-5ecc-730d-aa65-94eed91e751d", "name": "SD-WAN Module", "model": "PA-440-SDW", "status": "operational", "asset_id": "019e1d6b-6752-7108-b423-7377f09ee8b1", "metadata": "{\\"license\\":\\"Active\\"}", "created_at": "2026-06-26 12:34:22", "part_number": "PA-440-SDW", "install_date": "2024-04-12 00:00:00", "manufacturer": "Palo Alto", "serial_number": "SDW-FW001-01", "specifications": "{\\"throughput\\":\\"2Gbps\\",\\"supported_sessions\\":500000}", "component_type_id": "019e1d6b-66e8-7081-a085-a27436d650c6", "warranty_end_date": "2027-04-12 00:00:00"}}', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
(1017, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-26 22:20:08', '2026-06-26 22:20:08'),
(1018, 'Resource', 'Asset Transfer Updated by Admin User', 'App\\Models\\V1\\AssetTransfer', 'Updated', '019ec78f-6876-7104-b30e-ecdf440c2524', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"notes": null, "status": "pending", "approved_at": null, "approved_by": null}, "attributes": {"notes": "It''s approved", "status": "approved", "approved_at": "2026-06-26 22:31:14", "approved_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}}', NULL, '2026-06-26 22:31:14', '2026-06-26 22:31:14'),
(1019, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-06-29 22:35:10', '2026-06-29 22:35:10'),
(1020, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-06 23:22:29', '2026-07-06 23:22:29'),
(1021, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-07-06 23:22:43', '2026-07-06 23:22:43'),
(1022, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-07-07 14:29:10', '2026-07-07 14:29:10'),
(1023, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019e1d6b-6781-7284-a552-72c44fcb45ee', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 2, "quantity_available": 2}, "attributes": {"quantity_on_hand": 1, "quantity_available": 1}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1024, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019f3c05-4e51-71df-8930-e729428f5172', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019f3c05-4e51-71df-8930-e729428f5172", "reason": "Transfer to warehouse Repair Depot", "quantity": 1, "created_at": "2026-07-07 14:30:08", "transfer_id": "019ecca5-38c5-7101-840b-5aa6d834a383", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "quantity_after": 1, "transaction_at": "2026-07-07 14:30:08", "quantity_before": 2, "transaction_type": "issue"}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1025, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1026, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1027, 'Resource', 'Alert Created by Admin User', 'App\\Models\\V1\\Alert', 'Created', '019f3c05-4e6f-704f-a13b-84e2912ddf18', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019f3c05-4e6f-704f-a13b-84e2912ddf18", "title": "Low Stock Alert", "status": "active", "message": "Stock for Rack Server is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-07-07 14:30:08", "triggered_at": "2026-07-07 14:30:08"}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1028, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1029, 'Resource', 'Alert Created by Admin User', 'App\\Models\\V1\\Alert', 'Created', '019f3c05-4e7b-7243-80e0-b494e521a09d', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019f3c05-4e7b-7243-80e0-b494e521a09d", "title": "Low Stock Alert", "status": "active", "message": "Stock for Rack Server is below reorder point.", "severity": "high", "alert_type": "low_stock", "created_at": "2026-07-07 14:30:08", "triggered_at": "2026-07-07 14:30:08"}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1030, 'Notification', 'LowStockNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1031, 'Resource', 'Inventory Stock Created by Admin User', 'App\\Models\\V1\\InventoryStock', 'Created', '019f3c05-4e80-7155-b0ae-4ed244eeed21', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019f3c05-4e80-7155-b0ae-4ed244eeed21", "unit_cost": "12000.00", "created_at": "2026-07-07 14:30:08", "warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "reorder_point": 0, "quantity_on_hand": 0, "reorder_quantity": 0, "quantity_reserved": 0, "quantity_available": 0}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1032, 'Resource', 'Inventory Stock Updated by Admin User', 'App\\Models\\V1\\InventoryStock', 'Updated', '019f3c05-4e80-7155-b0ae-4ed244eeed21', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"quantity_on_hand": 0, "quantity_available": 0}, "attributes": {"quantity_on_hand": 1, "quantity_available": 1}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1033, 'Resource', 'Inventory Transaction Created by Admin User', 'App\\Models\\V1\\InventoryTransaction', 'Created', '019f3c05-4e86-71e3-82ef-f91a21a69973', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"attributes": {"id": "019f3c05-4e86-71e3-82ef-f91a21a69973", "reason": "Transfer from warehouse Data Center Spares", "quantity": 1, "created_at": "2026-07-07 14:30:08", "transfer_id": "019ecca5-38c5-7101-840b-5aa6d834a383", "performed_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "quantity_after": 1, "transaction_at": "2026-07-07 14:30:08", "quantity_before": 0, "transaction_type": "receive"}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1034, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1035, 'Notification', 'StockAdjustedNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1036, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ecca5-38c5-7101-840b-5aa6d834a383', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"status": "in_transit", "received_at": null, "received_by": null, "actual_delivery_date": null}, "attributes": {"status": "completed", "received_at": "2026-07-07 14:30:08", "received_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "actual_delivery_date": "2026-07-07 14:30:08"}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1037, 'Resource', 'Inventory Transfer Updated by Admin User', 'App\\Models\\V1\\InventoryTransfer', 'Updated', '019ecca5-38c5-7101-840b-5aa6d834a383', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"old": {"received_quantity": null}, "attributes": {"received_quantity": 1}}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
(1038, 'Notification', 'DatabaseNotification Notification sent', NULL, 'Notification Sent', NULL, NULL, NULL, '[]', NULL, '2026-07-07 14:30:10', '2026-07-07 14:30:10'),
(1039, 'Access', 'Authentication failed', NULL, 'Failed Login', NULL, NULL, NULL, '{"ip": "127.0.0.0", "risk": "high", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36", "identifiers": {"email": "admin@ism.com"}, "risk_reasons": ["auth_failure"]}', NULL, '2026-07-10 22:16:27', '2026-07-10 22:16:27'),
(1040, 'Access', 'Authentication failed', NULL, 'Failed Login', NULL, NULL, NULL, '{"ip": "127.0.0.0", "risk": "high", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36", "identifiers": {"email": "admin@ism.com"}, "risk_reasons": ["auth_failure"]}', NULL, '2026-07-10 22:16:31', '2026-07-10 22:16:31'),
(1041, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36"}', NULL, '2026-07-10 22:16:48', '2026-07-10 22:16:48'),
(1042, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-11 22:42:39', '2026-07-11 22:42:39'),
(1043, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 19:29:22', '2026-07-13 19:29:22'),
(1044, 'Access', 'Admin User logged out', NULL, 'Logout', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 19:33:59', '2026-07-13 19:33:59'),
(1045, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 19:38:09', '2026-07-13 19:38:09'),
(1046, 'Access', 'Admin User logged out', NULL, 'Logout', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 19:41:12', '2026-07-13 19:41:12'),
(1047, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 19:46:26', '2026-07-13 19:46:26'),
(1048, 'Access', 'Admin User logged out', NULL, 'Logout', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 22:49:40', '2026-07-13 22:49:40'),
(1049, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-13 22:49:53', '2026-07-13 22:49:53'),
(1050, 'Access', 'Admin User logged in', NULL, 'Login', NULL, 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"ip": "127.0.0.0", "guard": "web", "user_agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36"}', NULL, '2026-07-14 22:04:15', '2026-07-14 22:04:15');

INSERT INTO `alerts` (`id`, `asset_id`, `alert_type`, `severity`, `title`, `message`, `alert_data`, `status`, `acknowledged_by`, `acknowledged_at`, `resolved_by`, `resolved_at`, `triggered_at`, `expires_at`, `notification_channels`, `is_recurring`, `created_at`, `updated_at`) VALUES 
('019ec7e3-230d-72ca-bb56-900d4d05f1d0', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'acknowledged', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-19 23:16:47', NULL, NULL, '2026-06-15 01:16:52', NULL, NULL, 0, '2026-06-15 01:16:52', '2026-06-19 23:16:47'),
('019ec7e3-2313-7067-a0a6-e7eed65d5720', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-06-15 01:16:52', NULL, NULL, 0, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ed1e9-85c9-739a-82c0-c927760c3253', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-06-17 00:00:02', NULL, NULL, 0, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
('019ed1e9-85ff-70b3-9d39-7b87bae5172e', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-06-17 00:00:02', NULL, NULL, 0, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
('019ed70f-e3cb-72ff-98ca-7b19eb997d4f', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-06-18 00:00:03', NULL, NULL, 0, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
('019ed70f-e401-727c-86fa-7678684dd8fb', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Desktop Computer is below reorder point.', NULL, 'acknowledged', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-19 23:16:38', NULL, NULL, '2026-06-18 00:00:03', NULL, NULL, 0, '2026-06-18 00:00:03', '2026-06-19 23:16:38'),
('019f3c05-4e6f-704f-a13b-84e2912ddf18', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Rack Server is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-07-07 14:30:08', NULL, NULL, 0, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e7b-7243-80e0-b494e521a09d', NULL, 'low_stock', 'high', 'Low Stock Alert', 'Stock for Rack Server is below reorder point.', NULL, 'active', NULL, NULL, NULL, NULL, '2026-07-07 14:30:08', NULL, NULL, 0, '2026-07-07 14:30:08', '2026-07-07 14:30:08');

INSERT INTO `asset_accessories` (`id`, `asset_id`, `name`, `accessory_type`, `manufacturer`, `model`, `serial_number`, `part_number`, `status`, `quantity`, `specifications`, `metadata`, `created_at`, `updated_at`, `deleted_at`) VALUES ('019e370e-0b09-734b-a931-8d009f520150', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'Samsung 980 Pro NVMe', 'Internal Storage', 'Samsung', 'Pro 980', NULL, NULL, 'attached', 1, '[]', '[]', '2026-05-17 17:48:47', '2026-05-17 17:51:52', NULL);

INSERT INTO `asset_assignments` (`id`, `asset_id`, `assignment_type`, `assignable_id`, `assignable_type`, `assigned_by`, `assigned_at`, `returned_at`, `notes`, `assignment_conditions`, `is_active`, `created_at`, `updated_at`) VALUES 
('019e22f9-4764-7371-ac49-e1457c4f1f16', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'App\\Models\\V1\\Department', '019e1d6b-61e3-7275-97f2-ede4f2b9333f', 'App\\Models\\V1\\Department', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-13 20:11:57', '2026-05-14 15:50:35', NULL, '[]', 0, '2026-05-13 20:13:42', '2026-05-14 15:50:35'),
('019e2306-6605-72c3-9ae3-97d0488f3ff2', '019e1d6b-6736-73fa-a907-f28b79c33491', 'App\\Models\\V1\\Department', '019e1d6b-61e7-7175-8cd7-6452d16ab547', 'App\\Models\\V1\\Department', '019e1d6b-66d2-7119-a6bd-24bf028aed4c', '2026-05-13 20:27:47', '2026-05-13 20:33:57', 'Testing, Testing', '{"Testing": "One", "Testing 2": "Two"}', 0, '2026-05-13 20:28:02', '2026-05-14 06:06:43'),
('019e2537-5552-71ea-ad0a-6013b201a5cb', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Department', '019e1d6b-61e7-7175-8cd7-6452d16ab547', 'App\\Models\\V1\\Department', NULL, '2026-05-14 06:40:43', '2026-05-14 10:55:33', NULL, '[]', 0, '2026-05-14 06:40:43', '2026-05-14 10:55:33'),
('019e2620-a35d-70d8-9b17-1f244e091895', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Location', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 'App\\Models\\V1\\Location', NULL, '2026-05-14 10:55:33', '2026-05-14 14:52:03', NULL, '[]', 0, '2026-05-14 10:55:33', '2026-05-14 14:52:03'),
('019e26f2-8fec-7155-b75d-c986f4bf3da7', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Department', '019e1d6b-61f5-72b3-8013-222d622560d6', 'App\\Models\\V1\\Department', '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', '2026-05-14 14:44:30', '2026-05-14 14:50:01', NULL, '[]', 0, '2026-05-14 14:44:51', '2026-05-14 14:50:01'),
('019e2731-9ffd-7220-9f48-0ef692823671', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'App\\Models\\V1\\Department', '019e1d6b-61eb-731b-908b-51876779335a', 'App\\Models\\V1\\Department', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-14 15:53:17', '2026-05-18 11:21:45', NULL, '[]', 0, '2026-05-14 15:53:44', '2026-05-18 11:21:45'),
('019e2745-3104-700e-9b80-e67437d7bade', '019e1d6b-6736-73fa-a907-f28b79c33491', 'App\\Models\\V1\\WorkOrder', '019e1d6b-6763-735e-9e90-d0d5ef7896c8', 'App\\Models\\V1\\WorkOrder', '019e1d6b-66d2-7119-a6bd-24bf028aed4c', '2026-05-14 16:14:54', '2026-05-18 14:54:38', NULL, '[]', 0, '2026-05-14 16:15:06', '2026-05-18 14:54:38'),
('019e2746-eea6-73a5-bba1-72ab0d372ac0', '019e1d6b-674e-736f-bdaf-9031663cfa6a', 'App\\Models\\V1\\Location', '019e1d6b-61d4-7328-a77b-377a559d3094', 'App\\Models\\V1\\Location', NULL, '2026-05-14 16:17:00', '2026-05-18 15:01:58', NULL, '[]', 0, '2026-05-14 16:17:00', '2026-05-18 15:01:58'),
('019e274e-27f3-7334-9013-653f32dcb2e1', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Department', '019e1d6b-61eb-731b-908b-51876779335a', 'App\\Models\\V1\\Department', NULL, '2026-05-14 16:24:54', NULL, NULL, '[]', 1, '2026-05-14 16:24:54', '2026-05-14 16:24:54'),
('019e39fc-3e3f-7275-8280-2a5f25f9c1bd', '019e1d6b-674e-736f-bdaf-9031663cfa6a', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'App\\Models\\User', '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', '2026-05-18 07:27:53', NULL, NULL, '[]', 1, '2026-05-18 07:28:12', '2026-05-18 07:28:12'),
('019e3b95-673e-72e9-ab01-06e44d5c24aa', '019e1d6b-6736-73fa-a907-f28b79c33491', 'App\\Models\\User', '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', 'App\\Models\\User', '019e1d6b-66cb-735f-9274-66277289d546', '2026-05-18 14:54:46', NULL, NULL, '[]', 1, '2026-05-18 14:55:07', '2026-05-18 14:55:07'),
('019e3b9c-1db6-7037-a1ed-ce10eb4716d0', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Location', '019e1d6b-61d7-7020-bcf5-2dba4dd8f08f', 'App\\Models\\V1\\Location', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-18 15:02:14', NULL, NULL, '[]', 1, '2026-05-18 15:02:27', '2026-05-18 15:02:27'),
('019e3b9d-f268-7333-9c4d-f2b9d2cff16a', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Location', '019e1d6b-61d7-7020-bcf5-2dba4dd8f08f', 'App\\Models\\V1\\Location', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-18 15:02:14', NULL, NULL, '[]', 1, '2026-05-18 15:04:27', '2026-05-18 15:04:27'),
('019e3b9f-47b9-7191-a6f7-aadbb4500d03', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'App\\Models\\V1\\Location', '019e1d6b-61d7-7020-bcf5-2dba4dd8f08f', 'App\\Models\\V1\\Location', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-18 15:02:14', NULL, NULL, '[]', 1, '2026-05-18 15:05:54', '2026-05-18 15:05:54'),
('019ec68c-50f3-70b0-a225-191ce4d43550', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'App\\Models\\User', '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', 'App\\Models\\User', NULL, '2026-06-14 19:02:25', NULL, NULL, '{"notes": "Assigned to Network Engineer"}', 1, '2026-06-14 19:02:25', '2026-06-14 19:02:25'),
('019ec69b-c9f1-72a0-8f6f-d7012649a78a', '019e79b5-d895-73dd-8570-ececfa4586ed', 'App\\Models\\V1\\Department', '019e1d6b-61eb-731b-908b-51876779335a', 'App\\Models\\V1\\Department', NULL, '2026-06-14 19:19:19', NULL, NULL, '{"notes": "Assigned to development team."}', 1, '2026-06-14 19:19:19', '2026-06-14 19:19:19');

INSERT INTO `asset_categories` (`id`, `parent_category_id`, `name`, `code`, `tracking_type`, `description`, `icon`, `depreciation_life_years`, `depreciation_method`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-61ab-70b4-acbd-5fb94c29ba05', NULL, 'IT Hardware', 'IT-HW', 'serialized', NULL, NULL, 3, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61b3-72ab-9048-5604a338e6d4', NULL, 'Networking', 'NET', 'serialized', NULL, NULL, 5, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-14 18:33:54', NULL),
('019e1d6b-61b9-734f-afdb-4b62ddc089ee', '019e1d6b-61ab-70b4-acbd-5fb94c29ba05', 'Servers', 'SRV', 'serialized', NULL, NULL, 4, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61bd-71e6-898f-b13c2d7222d2', '019e1d6b-61ab-70b4-acbd-5fb94c29ba05', 'Workstations', 'WS', 'serialized', NULL, NULL, 3, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61c1-726b-b004-fe781902e4c9', NULL, 'Software', 'SW', 'serialized', NULL, NULL, 1, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61c4-70f4-85bc-030bfb35668b', NULL, 'Facilities', 'FAC', 'serialized', NULL, NULL, 10, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61c6-702a-9943-3bccc8c616b3', NULL, 'Vehicles', 'VEH', 'serialized', NULL, NULL, 5, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61c9-703b-b1f9-0328fab3927f', NULL, 'Office Equipment', 'OFF', 'serialized', NULL, NULL, 5, 'straight_line', 0, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e79ac-e9fb-709e-bfeb-8161f98f14cb', NULL, 'Laptop', 'LPTP', 'serialized', NULL, NULL, 5, 'straight_line', 0, 1, '2026-05-30 20:47:15', '2026-05-30 20:47:15', NULL);

INSERT INTO `asset_components` (`id`, `asset_id`, `component_type_id`, `name`, `manufacturer`, `model`, `serial_number`, `part_number`, `specifications`, `status`, `capacity`, `capacity_unit`, `install_date`, `warranty_end_date`, `metadata`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e36eb-0531-7247-aae8-1008842db617', '019e1d6b-6743-7170-9335-a3fa2d491e13', '019e1d6b-66e1-726a-866c-e78299431a75', 'Cameron Foreman', 'Dell', '990 Pro', 'SD345FG', NULL, '{"RAM": "32GB DDR5 4800 MHz", "Graphic": "NVIDIA GeForce RTX 3050 Ti (4GB GDDR6)", "Storage": "512GB M.2 PCIe NVMe SSD", "Processor": "12th Gen Intel Core i5-12500H to i9-12900HK"}', 'operational', 1.00, 'TB', '2006-04-29', '2010-04-12', '[]', '2026-05-17 17:10:32', '2026-06-12 11:27:28', NULL),
('019f02f5-5e8f-73c0-9ff6-72eb777a4a22', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-66da-7143-b336-13cc5512c39d', 'Power Supply 1', 'Dell', 'H750P-01', 'PSU-SRV001-01', 'H750P', '{"wattage": 750, "efficiency": "94%", "input_voltage": "100-240V"}', 'operational', NULL, NULL, '2024-02-05', '2027-02-05', '{"rack": "R1", "installed_by": "Tech Team A"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL),
('019f02f5-5ea9-70c9-99d5-4915f648e037', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-66da-7143-b336-13cc5512c39d', 'Power Supply 2', 'Dell', 'H750P-02', 'PSU-SRV001-02', 'H750P', '{"wattage": 750, "efficiency": "94%", "input_voltage": "100-240V"}', 'operational', NULL, NULL, '2024-02-05', '2027-02-05', '{"rack": "R1", "installed_by": "Tech Team A"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL),
('019f02f5-5eb1-7171-87e6-cd6aa21fb26a', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-66da-7143-b336-13cc5512c39d', 'RAID Controller', 'Broadcom', 'MegaRAID 9560-16i', 'RAID-SRV001-01', '9560-16i', '{"cache": "4GB", "interface": "PCIe 4.0 x8", "supported_drives": 16}', 'degraded', NULL, NULL, '2024-02-07', '2027-02-07', '{"notes": "One drive is rebuilding"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL),
('019f02f5-5eb8-7395-8914-4f4edb115029', '019e1d6b-6749-727f-ad3d-b86a53dbc1fe', '019e1d6b-66e5-7388-9bd5-e06812ae0464', 'Network Line Card 1', 'Cisco', 'C9300-48U', 'NC-SW001-01', 'C9300-48U', '{"ports": 48, "interface": "SFP+", "port_speed": "1Gbps"}', 'operational', NULL, NULL, '2023-11-10', '2026-11-10', '{"slot": "A1"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL),
('019f02f5-5ec2-707f-9cbc-bb1a0147e0fa', '019e1d6b-674e-736f-bdaf-9031663cfa6a', '019e1d6b-66e1-726a-866c-e78299431a75', 'Memory Module', 'Kingston', 'FURY Beast DDR5', 'MEM-WS101-01', 'KF552C40BB-32', '{"type": "DDR5", "speed": "5200MT/s", "capacity": 32, "capacity_unit": "GB"}', 'operational', NULL, NULL, '2024-03-25', '2027-03-25', '{"slot": "DIMM A1"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL),
('019f02f5-5ecc-730d-aa65-94eed91e751d', '019e1d6b-6752-7108-b423-7377f09ee8b1', '019e1d6b-66e8-7081-a085-a27436d650c6', 'SD-WAN Module', 'Palo Alto', 'PA-440-SDW', 'SDW-FW001-01', 'PA-440-SDW', '{"throughput": "2Gbps", "supported_sessions": 500000}', 'operational', NULL, NULL, '2024-04-12', '2027-04-12', '{"license": "Active"}', '2026-06-26 12:34:22', '2026-06-26 12:34:22', NULL);

INSERT INTO `asset_lifecycle_events` (`id`, `asset_id`, `event_type`, `from_status`, `to_status`, `from_phase`, `to_phase`, `description`, `event_data`, `performed_by`, `performed_by_name`, `work_order_id`, `approval_id`, `event_at`, `created_at`, `updated_at`) VALUES 
('019e253f-c0a5-7397-b26f-5368e9be0840', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_storage', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:49:55', '2026-05-14 06:49:55', '2026-05-14 06:49:55'),
('019e2540-874a-727b-a8fd-210ff5189439', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:50:46', '2026-05-14 06:50:46', '2026-05-14 06:50:46'),
('019e2540-f3bd-7335-98ae-9b99b8057927', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:51:14', '2026-05-14 06:51:14', '2026-05-14 06:51:14'),
('019e2541-35c9-71ac-8e08-1c63fbff1be5', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:51:31', '2026-05-14 06:51:31', '2026-05-14 06:51:31'),
('019e2541-7167-70d9-9c85-d68f94df2a12', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:51:46', '2026-05-14 06:51:46', '2026-05-14 06:51:46'),
('019e2541-a0a2-70cd-a334-63768e158cb3', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-14 06:51:58', '2026-05-14 06:51:58', '2026-05-14 06:51:58'),
('019e2cde-c321-722b-a259-02540b0a3792', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'under_maintenance', NULL, NULL, 'changing staus', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:20:56', '2026-05-15 18:20:56', '2026-05-15 18:20:56'),
('019e2cde-c347-722f-94f8-51188fcdb44b', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'phase_change', NULL, NULL, 'procurement', 'maintenance', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:20:57', '2026-05-15 18:20:57', '2026-05-15 18:20:57'),
('019e2cdf-10aa-7102-9477-21d9062c1dd1', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'under_maintenance', NULL, NULL, 'changing staus', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:21:16', '2026-05-15 18:21:16', '2026-05-15 18:21:16'),
('019e2cdf-10b6-725d-bbc6-c7fcd025a3f9', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'phase_change', NULL, NULL, 'procurement', 'maintenance', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:21:16', '2026-05-15 18:21:16', '2026-05-15 18:21:16'),
('019e2cdf-e753-7076-b6fe-27cd4c8fab5e', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'under_maintenance', NULL, NULL, 'under maintenance', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:22:11', '2026-05-15 18:22:11', '2026-05-15 18:22:11'),
('019e2cdf-e75e-734b-899c-08ea121e2b1a', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'phase_change', NULL, NULL, 'procurement', 'maintenance', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:22:11', '2026-05-15 18:22:11', '2026-05-15 18:22:11'),
('019e2ce4-866f-7355-89ca-fdca4f12078d', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'under_repair', 'under_repair', NULL, NULL, 'testing
', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:27:14', '2026-05-15 18:27:14', '2026-05-15 18:27:14'),
('019e2ce5-e0e8-72a0-abe1-55a83850fa85', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'status_change', 'in_use', 'in_use', NULL, NULL, 'Device repaired and submitted to user', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:28:43', '2026-05-15 18:28:43', '2026-05-15 18:28:43'),
('019e2ce5-e100-738c-a703-adca7bd27b4e', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'phase_change', NULL, NULL, 'procurement', 'operation', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-15 18:28:43', '2026-05-15 18:28:43', '2026-05-15 18:28:43'),
('019e3784-0886-7010-a951-5d5a80d2c7da', '019e1d6b-6736-73fa-a907-f28b79c33491', 'transfer', NULL, NULL, NULL, NULL, 'Asset transferred from East Coast Data Center to Global Headquarters', '{"to_location": "Global Headquarters", "transfer_id": "019e377e-bc74-705e-8151-a31e02054fe1", "from_location": "East Coast Data Center"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-17 19:57:40', '2026-05-17 19:57:40', '2026-05-17 19:57:40'),
('019e39a0-f137-70d8-b538-c3e5054bdf2b', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'transfer', NULL, NULL, NULL, NULL, 'Asset transferred from East Coast Data Center to EMEA Regional Office', '{"to_location": "EMEA Regional Office", "transfer_id": "019e3998-ccab-71ef-bd11-9233e3564186", "from_location": "East Coast Data Center"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-18 05:48:29', '2026-05-18 05:48:29', '2026-05-18 05:48:29'),
('019e3ad2-103f-734d-8238-5410791d3f00', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'return', NULL, NULL, NULL, NULL, 'Asset returned from App\\Models\\Department: Software Development', '{"assignable_name": "Software Development", "assignment_type": "App\\\\Models\\\\Department"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-18 11:21:45', '2026-05-18 11:21:45', '2026-05-18 11:21:45'),
('019e3b94-f787-70ff-b117-26038cd94cb8', '019e1d6b-6736-73fa-a907-f28b79c33491', 'return', NULL, NULL, NULL, NULL, 'Asset returned from App\\Models\\WorkOrder: Unknown', '{"assignable_name": "Unknown", "assignment_type": "App\\\\Models\\\\WorkOrder"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-18 14:54:38', '2026-05-18 14:54:38', '2026-05-18 14:54:38'),
('019e3e4d-980f-71b0-a4e8-fd86aff7338c', '019e3c51-30f4-70f4-a45d-3637111a6c30', 'status_change', 'in_storage', 'received', 'procurement', 'procurement', 'Test', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-19 08:05:33', '2026-05-19 08:05:33', '2026-05-19 08:05:33'),
('019e3e4d-9821-723b-a1c2-4b8b7eec9ed8', '019e3c51-30f4-70f4-a45d-3637111a6c30', 'phase_change', NULL, NULL, 'procurement', 'receipt', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-19 08:05:33', '2026-05-19 08:05:33', '2026-05-19 08:05:33'),
('019e3e52-e5d4-71f7-850e-a0616254cc36', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'status_change', 'in_storage', 'ordered', 'procurement', 'procurement', NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-19 08:11:20', '2026-05-19 08:11:20', '2026-05-19 08:11:20'),
('019e3e52-e5ec-7284-9b20-9b88805ce0c3', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'phase_change', NULL, NULL, 'procurement', 'procurement', 'Auto-updated from status change', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-19 08:11:20', '2026-05-19 08:11:20', '2026-05-19 08:11:20'),
('019e3e53-0d3e-7149-99b1-ae94cea82255', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'status_change', 'ordered', 'in_storage', 'procurement', 'procurement', NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-05-19 08:11:30', '2026-05-19 08:11:30', '2026-05-19 08:11:30'),
('019ec68c-50f8-71c8-9fe3-a40f1e6df264', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'assignment', NULL, NULL, NULL, NULL, 'Asset assigned to App\\Models\\User: Network Engineer', '{"notes": "Assigned to Network Engineer", "assigned_by": "Admin User", "assignable_name": "Network Engineer", "assignment_type": "App\\\\Models\\\\User"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-06-14 19:02:25', '2026-06-14 19:02:25', '2026-06-14 19:02:25'),
('019ec69a-5778-7372-81f6-b1d8276aa4f7', '019e79b5-d895-73dd-8570-ececfa4586ed', 'status_change', 'draft', 'deployed', 'operation', 'operation', 'Changed status from draft to deployed for testing purpose', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-06-14 19:17:44', '2026-06-14 19:17:44', '2026-06-14 19:17:44'),
('019ec69a-577c-7147-b082-fb0625fe3546', '019e79b5-d895-73dd-8570-ececfa4586ed', 'phase_change', NULL, NULL, 'operation', 'deployment', 'Changed status from draft to deployed for testing purpose', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-06-14 19:17:44', '2026-06-14 19:17:44', '2026-06-14 19:17:44'),
('019ec69b-21cd-70a7-b2c5-d44afca75b79', '019e79b5-d895-73dd-8570-ececfa4586ed', 'status_change', 'deployed', 'in_storage', 'deployment', 'deployment', NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-06-14 19:18:36', '2026-06-14 19:18:36', '2026-06-14 19:18:36'),
('019ec69b-c9f8-72bb-9eb6-4cffa543a1ca', '019e79b5-d895-73dd-8570-ececfa4586ed', 'assignment', NULL, NULL, NULL, NULL, 'Asset assigned to App\\Models\\V1\\Department: Software Development', '{"notes": "Assigned to development team.", "assigned_by": "Admin User", "assignable_name": "Software Development", "assignment_type": "App\\\\Models\\\\V1\\\\Department"}', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', NULL, NULL, '2026-06-14 19:19:19', '2026-06-14 19:19:19', '2026-06-14 19:19:19');

INSERT INTO `asset_transfers` (`id`, `asset_id`, `from_location_id`, `to_location_id`, `status`, `reason`, `requested_by`, `approved_by`, `approved_at`, `expected_transfer_date`, `actual_transfer_date`, `chain_of_custody`, `transfer_method`, `tracking_number`, `notes`, `verification_data`, `created_at`, `updated_at`) VALUES 
('019e377e-bc74-705e-8151-a31e02054fe1', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-61d4-7328-a77b-377a559d3094', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 'completed', 'fsdfasdf', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-17 19:54:15', NULL, '2026-05-17 19:57:40', '[{"timestamp":"2026-05-17T19:54:15.063551Z","action":"Approved","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Approved"},{"timestamp":"2026-05-17T19:55:53.104587Z","action":"Shipped","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Tracking: 13564"},{"timestamp":"2026-05-17T19:57:40.355249Z","action":"Received","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Testing"}]', 'Internal', '13564', 'Testing', '{"Done": "Done"}', '2026-05-17 19:51:53', '2026-05-17 19:57:40'),
('019e3998-ccab-71ef-bd11-9233e3564186', '019e1d6b-6743-7170-9335-a3fa2d491e13', '019e1d6b-61d4-7328-a77b-377a559d3094', '019e1d6b-61dd-7252-b30c-87ef0306f3a0', 'completed', 'Testing', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-18 05:47:58', '2026-05-21 05:39:35', '2026-05-18 05:48:29', '[{"timestamp":"2026-05-18T05:39:35.747353Z","action":"Requested","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Testing"},{"timestamp":"2026-05-18T05:47:58.677485Z","action":"Approved","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Asset Transfer Approved"},{"timestamp":"2026-05-18T05:48:14.570890Z","action":"Shipped","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Tracking: 45345345"},{"timestamp":"2026-05-18T05:48:29.365160Z","action":"Received","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"adsfsdafdsa"}]', NULL, '45345345', 'adsfsdafdsa', '{"Done": "Done"}', '2026-05-18 05:39:35', '2026-05-18 05:48:29'),
('019e399a-6742-700d-b5de-d25d2f9c9316', '019e1d6b-6749-727f-ad3d-b86a53dbc1fe', '019e1d6b-61d4-7328-a77b-377a559d3094', '019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', 'cancelled', 'Testing', '019e1d6b-66ac-71d4-852f-c20f798be9d9', NULL, NULL, '2026-05-21 05:41:20', NULL, '[{"timestamp":"2026-05-18T05:41:20.880441Z","action":"Requested","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Testing"},{"timestamp":"2026-05-28T05:58:00.564209Z","action":"Cancelled","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"No Reason\\\\"}]', NULL, NULL, 'No Reason\\', NULL, '2026-05-18 05:41:20', '2026-05-28 10:28:00'),
('019ec78f-6876-7104-b30e-ecdf440c2524', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', '019e1d6b-61d7-7020-bcf5-2dba4dd8f08f', 'approved', 'Testing for approval', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-26 22:31:14', '2026-06-17 23:45:24', NULL, '[{"timestamp":"2026-06-14T19:15:24.934930Z","action":"Requested","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"Testing for approval"},{"timestamp":"2026-06-26T18:01:14.290172Z","action":"Approved","user_id":"019e1d6b-66ac-71d4-852f-c20f798be9d9","user_name":"Admin User","notes":"It''s approved"}]', 'Shipment', '345ASDF', 'It''s approved', NULL, '2026-06-14 23:45:24', '2026-06-26 22:31:14');

INSERT INTO `asset_types` (`id`, `category_id`, `name`, `code`, `description`, `manufacturer`, `model`, `model_number`, `part_number`, `sku`, `specifications`, `default_attributes`, `component_schema`, `accessory_schema`, `network_schema`, `default_purchase_cost`, `default_salvage_value`, `default_warranty_months`, `default_lifecycle_months`, `default_maintenance_interval_days`, `power_requirements`, `environmental_requirements`, `compliance_class`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-66da-7143-b336-13cc5512c39d', '019e1d6b-61b9-734f-afdb-4b62ddc089ee', 'Rack Server', 'RACK-SRV', NULL, 'Dell', 'PowerEdge R760', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12000.00, 1000.00, 36, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e1d6b-66de-71d5-a5a2-4a2d8c36f197', '019e1d6b-61b9-734f-afdb-4b62ddc089ee', 'Blade Server', 'BLADE-SRV', NULL, 'HP', 'Synergy 480', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15000.00, 1200.00, 12, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e1d6b-66e1-726a-866c-e78299431a75', '019e1d6b-61bd-71e6-898f-b13c2d7222d2', 'Desktop Computer', 'DESKTOP', NULL, 'Lenovo', 'ThinkCentre M90', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1500.00, 100.00, 12, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e1d6b-66e5-7388-9bd5-e06812ae0464', '019e1d6b-61b3-72ab-9048-5604a338e6d4', 'Network Switch', 'SWITCH', NULL, 'Cisco', 'Catalyst 9300', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4500.00, 300.00, 12, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e1d6b-66e8-7081-a085-a27436d650c6', '019e1d6b-61b3-72ab-9048-5604a338e6d4', 'Firewall', 'FW', NULL, 'Palo Alto', 'PA-440', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3500.00, NULL, 12, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e1d6b-66ed-731c-9377-d4e3cbb0ae3d', '019e1d6b-61c1-726b-b004-fe781902e4c9', 'Operating System', 'OS', NULL, 'Microsoft', 'Windows Server 2022', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1200.00, NULL, 12, 60, 90, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-14 18:41:13', NULL),
('019e79af-4c60-71a6-94ab-e10f53f15c5f', '019e79ac-e9fb-709e-bfeb-8161f98f14cb', 'Dell Precision 5560', 'LAPTOP-001', NULL, 'Dell', 'Precision', '5560', NULL, NULL, '{"RAM": "32GB", "Storage": "512GB SSD NVMe", "Processor": "Intel 11th Gen i9"}', '{"Operating System": "Windows 11 Pro"}', NULL, NULL, NULL, 45000.00, NULL, 24, 60, 90, NULL, NULL, NULL, 1, '2026-05-30 20:49:52', '2026-05-30 20:49:52', NULL);

INSERT INTO `assets` (`id`, `asset_type_id`, `category_id`, `asset_tag`, `serial_number`, `barcode`, `rfid_tag`, `name`, `description`, `status`, `lifecycle_phase`, `ownership`, `location_id`, `purchase_cost`, `current_value`, `salvage_value`, `replacement_cost`, `insurance_value`, `currency`, `purchase_date`, `deployment_date`, `end_of_life_date`, `end_of_support_date`, `lease_end_date`, `depreciation_method`, `useful_life_months`, `monthly_depreciation`, `accumulated_depreciation`, `vendor_id`, `procurement_order_id`, `purchase_order_number`, `invoice_number`, `warranty_reference`, `ip_address`, `mac_address`, `firmware_info`, `os_version`, `custom_attributes`, `metadata`, `parent_asset_id`, `last_audit_date`, `next_audit_date`, `last_audit_by`, `last_maintenance_date`, `next_maintenance_date`, `maintenance_interval_days`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-66da-7143-b336-13cc5512c39d', '019e1d6b-61b9-734f-afdb-4b62ddc089ee', 'SRV-001', 'DELL-ABC123', NULL, NULL, 'Database Server 1', NULL, 'in_storage', 'operation', 'owned', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 12500.00, 12116.66, 1000.00, NULL, NULL, 'AFN', '2024-01-15', '2024-02-01', NULL, NULL, NULL, 'straight_line', 60, 191.67, 383.34, '019e1d6b-61fe-70a8-b866-c2392312bbe5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-12 18:20:38', '2026-06-14 17:56:59', NULL),
('019e1d6b-6743-7170-9335-a3fa2d491e13', '019e1d6b-66da-7143-b336-13cc5512c39d', '019e1d6b-61b9-734f-afdb-4b62ddc089ee', 'SRV-002', 'DELL-DEF456', NULL, NULL, 'App Server 1', NULL, 'in_storage', 'procurement', 'owned', '019e1d6b-61dd-7252-b30c-87ef0306f3a0', 11000.00, 11000.00, NULL, NULL, NULL, 'AFN', '2024-02-10', NULL, NULL, NULL, NULL, NULL, NULL, 183.33, 0.00, '019e1d6b-61fe-70a8-b866-c2392312bbe5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28', '2022-09-04', 90, 1, '2026-05-12 18:20:38', '2026-05-28 22:29:22', NULL),
('019e1d6b-6749-727f-ad3d-b86a53dbc1fe', '019e1d6b-66e5-7388-9bd5-e06812ae0464', '019e1d6b-61b3-72ab-9048-5604a338e6d4', 'SW-001', 'CISCO-SW001', NULL, NULL, 'Core Switch', NULL, 'in_use', 'procurement', 'owned', '019e1d6b-61d4-7328-a77b-377a559d3094', 5000.00, 5000.00, NULL, NULL, NULL, 'AFN', '2023-11-01', NULL, NULL, NULL, NULL, NULL, NULL, 83.33, 0.00, '019e1d6b-6204-73ce-af28-77ed0b7e4a9c', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-12 18:20:38', '2026-05-16 10:33:21', NULL),
('019e1d6b-674e-736f-bdaf-9031663cfa6a', '019e1d6b-66e1-726a-866c-e78299431a75', '019e1d6b-61bd-71e6-898f-b13c2d7222d2', 'WS-101', 'LENOVO-WS101', NULL, NULL, 'IT Workstation', NULL, 'in_use', 'procurement', 'owned', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 1600.00, 1333.34, NULL, NULL, NULL, 'AFN', '2024-03-20', NULL, NULL, NULL, NULL, 'declining_balance', NULL, 133.33, 266.66, '019e1d6b-620c-7341-a2f3-06dd9e411631', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-12 18:20:38', '2026-06-14 17:56:59', NULL),
('019e1d6b-6752-7108-b423-7377f09ee8b1', '019e1d6b-66e8-7081-a085-a27436d650c6', '019e1d6b-61b3-72ab-9048-5604a338e6d4', 'FW-001', 'PA-FW001', NULL, NULL, 'Perimeter Firewall', NULL, 'in_use', 'operation', 'owned', '019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', 3800.00, 3800.00, NULL, NULL, NULL, 'AFN', '2024-04-05', NULL, NULL, NULL, NULL, NULL, NULL, 63.33, 0.00, '019e1d6b-620f-7210-9b3b-283975158533', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-12 18:20:38', '2026-05-16 10:33:30', NULL),
('019e3c51-30f4-70f4-a45d-3637111a6c30', '019e1d6b-66da-7143-b336-13cc5512c39d', '019e1d6b-61b9-734f-afdb-4b62ddc089ee', '46SADFA', NULL, NULL, NULL, 'Dell Edge Server 755', NULL, 'received', 'receipt', 'owned', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 155000.00, 155000.00, NULL, NULL, NULL, 'AFN', '2026-05-18', NULL, NULL, NULL, NULL, NULL, 36, 4305.56, 0.00, '019e1d6b-61fe-70a8-b866-c2392312bbe5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-18 18:20:14', '2026-05-19 08:05:33', NULL),
('019e79b5-d895-73dd-8570-ececfa4586ed', '019e79af-4c60-71a6-94ab-e10f53f15c5f', '019e79ac-e9fb-709e-bfeb-8161f98f14cb', 'TAG-R-0007', NULL, NULL, NULL, 'Graphic Designer Workstation Laptop', NULL, 'in_use', 'deployment', 'owned', '019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', 45000.00, 43750.00, 15000.00, NULL, NULL, 'AFN', '2026-04-14', '2026-06-10', NULL, NULL, NULL, 'straight_line', 24, NULL, 1250.00, '019e1d6b-61fe-70a8-b866-c2392312bbe5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-05-30 20:57:01', '2026-06-14 19:19:19', NULL),
('019ec0c3-d67b-739b-9f83-4e3e98a30893', '019e79af-4c60-71a6-94ab-e10f53f15c5f', '019e79ac-e9fb-709e-bfeb-8161f98f14cb', 'AST-2026-0001', NULL, NULL, NULL, 'Finance Manager PR-5560', NULL, 'in_storage', 'operation', 'owned', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 35000.00, 32916.66, 10000.00, NULL, NULL, 'AFN', '2026-05-14', '2026-06-13', NULL, NULL, NULL, 'straight_line', 24, 1041.67, 2083.34, '019e1d6b-61fe-70a8-b866-c2392312bbe5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90, 1, '2026-06-13 16:05:20', '2026-06-14 17:56:59', NULL);

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_email`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `changed_fields`, `ip_address`, `user_agent`, `session_id`, `request_id`, `description`, `metadata`, `created_at`, `updated_at`) VALUES 
('019ebb88-00ac-7046-bd50-072d06bcfd55', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-677b-720b-957d-30d675816c64', '{"updated_at": "2026-06-12T11:11:35.000000Z", "quantity_on_hand": 20, "quantity_available": 15}', '{"updated_at": "2026-06-12 15:41:53", "quantity_on_hand": 22, "quantity_available": 17}', '["quantity_on_hand", "quantity_available", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
('019ebb89-ccf9-721a-ad1c-f0da4d74e9ed', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-677b-720b-957d-30d675816c64', '{"updated_at": "2026-06-12T11:11:53.000000Z", "quantity_on_hand": 22, "quantity_available": 17}', '{"updated_at": "2026-06-12 15:43:50", "quantity_on_hand": 20, "quantity_available": 15}', '["quantity_on_hand", "quantity_available", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
('019ec0c3-d685-710c-9c58-f890f3666c89', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\Asset', '019ec0c3-d67b-739b-9f83-4e3e98a30893', NULL, '{"id": "019ec0c3-d67b-739b-9f83-4e3e98a30893", "name": "Finance Manager PR-5560", "status": "in_use", "asset_tag": "AST-2026-0001", "ownership": "owned", "vendor_id": null, "created_at": "2026-06-13 16:05:20", "updated_at": "2026-06-13 16:05:20", "category_id": "019e79ac-e9fb-709e-bfeb-8161f98f14cb", "description": null, "location_id": null, "asset_type_id": "019e79af-4c60-71a6-94ab-e10f53f15c5f", "purchase_cost": 35000, "purchase_date": null, "salvage_value": null, "deployment_date": null, "lifecycle_phase": "operation", "useful_life_months": 24, "depreciation_method": "straight_line"}', '["asset_tag", "asset_type_id", "name", "category_id", "status", "lifecycle_phase", "ownership", "description", "purchase_cost", "salvage_value", "depreciation_method", "useful_life_months", "purchase_date", "deployment_date", "vendor_id", "location_id", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on Asset', NULL, '2026-06-13 16:05:20', '2026-06-13 16:05:20'),
('019ec0c4-db69-7111-885f-473c78548970', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019ec0c3-d67b-739b-9f83-4e3e98a30893', '{"ownership": "owned", "vendor_id": null, "updated_at": "2026-06-13T11:35:20.000000Z", "location_id": null, "purchase_cost": "35000.00"}', '{"ownership": "owned", "vendor_id": "019e1d6b-61fe-70a8-b866-c2392312bbe5", "updated_at": "2026-06-13 16:06:27", "location_id": "019e1d6b-61d0-73b6-9d54-29fd39668ab6", "purchase_cost": 35000}', '["ownership", "location_id", "purchase_cost", "vendor_id", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-13 16:06:27', '2026-06-13 16:06:27'),
('019ec1b8-ffd6-71b3-a4bc-4421c34ec014', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\Warranty', '019ec1b8-ffd1-7212-8f1c-aa16b4c63394', NULL, '{"id": "019ec1b8-ffd1-7212-8f1c-aa16b4c63394", "cost": null, "type": "manufacturer", "terms": "[]", "status": "active", "asset_id": "019e3c51-30f4-70f4-a45d-3637111a6c30", "end_date": "2026-10-01 00:00:00", "vendor_id": "019e1d6b-61fe-70a8-b866-c2392312bbe5", "auto_renew": false, "created_at": "2026-06-13 20:33:07", "exclusions": "[]", "start_date": "2025-10-01 00:00:00", "updated_at": "2026-06-13 20:33:07", "claim_history": "[{\\"date\\":null,\\"description\\":null,\\"status\\":null}]", "support_email": null, "support_phone": null, "coverage_level": "partial", "duration_months": 12, "support_contact": null, "warranty_number": "WAR-2026-0002", "covered_components": "[]"}', '["asset_id", "vendor_id", "warranty_number", "type", "coverage_level", "status", "start_date", "end_date", "duration_months", "cost", "terms", "covered_components", "exclusions", "claim_history", "support_contact", "support_phone", "support_email", "auto_renew", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on Warranty', NULL, '2026-06-13 20:33:07', '2026-06-13 20:33:07'),
('019ec240-1178-73f0-b006-3309dcb58363', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-677b-720b-957d-30d675816c64', '{"updated_at": "2026-06-12T11:13:50.000000Z", "quantity_on_hand": 20, "quantity_available": 15}', '{"updated_at": "2026-06-13 23:00:39", "quantity_on_hand": 27, "quantity_available": 22}', '["quantity_on_hand", "quantity_available", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
('019ec626-b6f6-706d-b1fc-2554be256799', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-677b-720b-957d-30d675816c64', '{"metadata": null, "updated_at": "2026-06-13T18:30:39.000000Z", "reorder_point": 5}', '{"metadata": "[]", "updated_at": "2026-06-14 17:11:26", "reorder_point": 30}', '["reorder_point", "metadata", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-14 17:11:26', '2026-06-14 17:11:26'),
('019ec627-bed0-711a-81b7-2c44c31bc54b', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019ec0c3-d67b-739b-9f83-4e3e98a30893', '{"status": "in_use", "ownership": "owned", "updated_at": "2026-06-13T11:36:27.000000Z", "purchase_cost": "35000.00"}', '{"status": "in_storage", "ownership": "owned", "updated_at": "2026-06-14 17:12:34", "purchase_cost": 35000}', '["status", "ownership", "purchase_cost", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-14 17:12:34', '2026-06-14 17:12:34'),
('019ec62d-15d1-710a-86cc-43499cd05a0d', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019ec0c3-d67b-739b-9f83-4e3e98a30893', '{"ownership": "owned", "updated_at": "2026-06-14T12:42:34.000000Z", "purchase_cost": "35000.00", "salvage_value": null}', '{"ownership": "owned", "updated_at": "2026-06-14 17:18:24", "purchase_cost": 35000, "salvage_value": 10000}', '["ownership", "purchase_cost", "salvage_value", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-14 17:18:24', '2026-06-14 17:18:24'),
('019ec62d-9d3b-7391-8f3b-4853aa727563', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019ec0c3-d67b-739b-9f83-4e3e98a30893', '{"ownership": "owned", "updated_at": "2026-06-14T12:48:24.000000Z", "purchase_cost": "35000.00", "purchase_date": null, "salvage_value": "10000.00", "deployment_date": null}', '{"ownership": "owned", "updated_at": "2026-06-14 17:18:58", "purchase_cost": 35000, "purchase_date": "2026-05-14 00:00:00", "salvage_value": 10000, "deployment_date": "2026-06-13 00:00:00"}', '["ownership", "purchase_cost", "salvage_value", "purchase_date", "deployment_date", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-14 17:18:58', '2026-06-14 17:18:58'),
('019ec62e-5807-7315-8e17-86473b666eb7', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019e79b5-d895-73dd-8570-ececfa4586ed', '{"ownership": "owned", "updated_at": "2026-05-30T16:27:01.000000Z", "purchase_cost": null, "purchase_date": null, "salvage_value": null, "deployment_date": null, "useful_life_months": null, "depreciation_method": null}', '{"ownership": "owned", "updated_at": "2026-06-14 17:19:46", "purchase_cost": 45000, "purchase_date": "2026-04-14 00:00:00", "salvage_value": 15000, "deployment_date": "2026-06-10 00:00:00", "useful_life_months": 24, "depreciation_method": "straight_line"}', '["ownership", "purchase_cost", "salvage_value", "purchase_date", "deployment_date", "depreciation_method", "useful_life_months", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-14 17:19:46', '2026-06-14 17:19:46'),
('019ec69b-c9f6-7061-a7dd-5335612c36bb', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Asset', '019e79b5-d895-73dd-8570-ececfa4586ed', '{"status": "in_storage", "updated_at": "2026-06-14T14:48:36.000000Z"}', '{"status": "in_use", "updated_at": "2026-06-14 19:19:19"}', '["status", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Asset', NULL, '2026-06-14 19:19:19', '2026-06-14 19:19:19'),
('019ec7bb-2f8a-703d-ac90-97daa8447263', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\InventoryTransfer', '019ec7bb-2f83-7147-a090-2d248f5ec535', NULL, '{"id": "019ec7bb-2f83-7147-a090-2d248f5ec535", "reason": "Testing", "carrier": "Shipper", "quantity": 2, "created_at": "2026-06-15 00:33:13", "updated_at": "2026-06-15 00:33:13", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "transfer_cost": null, "to_warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "tracking_number": "234sdfasf", "from_warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1"}', '["asset_type_id", "from_warehouse_id", "to_warehouse_id", "quantity", "reason", "carrier", "tracking_number", "transfer_cost", "requested_by", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on InventoryTransfer', NULL, '2026-06-15 00:33:13', '2026-06-15 00:33:13'),
('019ec7c2-458a-7150-a89a-49ab1eddeb2a', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ec7bb-2f83-7147-a090-2d248f5ec535', '{"status": "pending", "updated_at": "2026-06-14T20:03:13.000000Z", "approved_at": null, "approved_by": null}', '{"status": "approved", "updated_at": "2026-06-15 00:40:58", "approved_at": "2026-06-15 00:40:58", "approved_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}', '["status", "approved_by", "approved_at", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-06-15 00:40:58', '2026-06-15 00:40:58'),
('019ec7cc-788c-72f4-ade0-b6747a6afa3b', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ec7bb-2f83-7147-a090-2d248f5ec535', '{"updated_at": "2026-06-14T20:10:58.000000Z", "expected_delivery_date": null}', '{"updated_at": "2026-06-15 00:52:06", "expected_delivery_date": "2026-06-20 00:00:00"}', '["expected_delivery_date", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-06-15 00:52:06', '2026-06-15 00:52:06'),
('019ec7e3-22ff-7159-855a-cd5b20d783c9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-677b-720b-957d-30d675816c64', '{"quantity_on_hand": 27, "quantity_available": 24}', '{"quantity_on_hand": 25, "quantity_available": 22}', '["quantity_on_hand", "quantity_available"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ec7e3-2319-71cc-a104-f4a5d9511904', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\InventoryStock', '019ec7e3-2318-7296-90de-1be91b047346', NULL, '{"id": "019ec7e3-2318-7296-90de-1be91b047346", "unit_cost": "1500.00", "created_at": "2026-06-15 01:16:52", "updated_at": "2026-06-15 01:16:52", "warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "reorder_point": 0, "quantity_on_hand": 0, "reorder_quantity": 0, "quantity_reserved": 0, "quantity_available": 0}', '["warehouse_id", "asset_type_id", "quantity_on_hand", "quantity_reserved", "quantity_available", "reorder_point", "reorder_quantity", "unit_cost", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on InventoryStock', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ec7e3-231b-7287-b30b-c9e7ea9a623a', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019ec7e3-2318-7296-90de-1be91b047346', '{"quantity_on_hand": 0, "quantity_available": 0}', '{"quantity_on_hand": 2, "quantity_available": 2}', '["quantity_on_hand", "quantity_available"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ec7e3-2325-70a8-9e3e-cfb6ee85692c', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ec7bb-2f83-7147-a090-2d248f5ec535', '{"status": "in_transit", "updated_at": "2026-06-14T20:36:43.000000Z", "received_at": null, "received_by": null, "actual_delivery_date": null}', '{"status": "completed", "updated_at": "2026-06-15 01:16:52", "received_at": "2026-06-15 01:16:52", "received_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "actual_delivery_date": "2026-06-15 01:16:52"}', '["status", "actual_delivery_date", "received_by", "received_at", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ecca5-38c9-732b-aff1-aa0487b5f13a', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\InventoryTransfer', '019ecca5-38c5-7101-840b-5aa6d834a383', NULL, '{"id": "019ecca5-38c5-7101-840b-5aa6d834a383", "reason": "asdfasdfads", "status": "pending", "carrier": null, "quantity": 1, "created_at": "2026-06-15 23:27:20", "updated_at": "2026-06-15 23:27:20", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "transfer_cost": null, "to_warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "tracking_number": null, "from_warehouse_id": "019e1d6b-670d-72f8-a30a-82abcc264a52", "expected_delivery_date": "2026-06-16 00:00:00"}', '["from_warehouse_id", "to_warehouse_id", "asset_type_id", "quantity", "reason", "requested_by", "status", "tracking_number", "transfer_cost", "carrier", "expected_delivery_date", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on InventoryTransfer', NULL, '2026-06-15 23:27:20', '2026-06-15 23:27:20'),
('019ecca5-38d4-72c5-a082-0079351faa40', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\InventoryTransfer', '019ecca5-38d4-72c5-a082-007934c31ec8', NULL, '{"id": "019ecca5-38d4-72c5-a082-007934c31ec8", "reason": "asdfasdfads", "status": "pending", "carrier": null, "quantity": 2, "created_at": "2026-06-15 23:27:20", "updated_at": "2026-06-15 23:27:20", "requested_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "asset_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "transfer_cost": null, "to_warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "tracking_number": null, "from_warehouse_id": "019e1d6b-6708-7131-b606-7b77828fbbc1", "expected_delivery_date": "2026-06-16 00:00:00"}', '["from_warehouse_id", "to_warehouse_id", "asset_type_id", "quantity", "reason", "requested_by", "status", "tracking_number", "transfer_cost", "carrier", "expected_delivery_date", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on InventoryTransfer', NULL, '2026-06-15 23:27:20', '2026-06-15 23:27:20'),
('019ecfee-f2ef-7256-8dea-581aa4928163', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ecca5-38c5-7101-840b-5aa6d834a383', '{"status": "pending", "updated_at": "2026-06-15T18:57:20.000000Z", "approved_at": null, "approved_by": null}', '{"status": "approved", "updated_at": "2026-06-16 14:46:44", "approved_at": "2026-06-16 14:46:44", "approved_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9"}', '["status", "approved_by", "approved_at", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-06-16 14:46:44', '2026-06-16 14:46:44'),
('019ed00b-50d1-70d4-85f7-6922b51da486', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ec7bb-2f83-7147-a090-2d248f5ec535', '{"updated_at": "2026-06-14T20:46:52.000000Z", "is_reconciled": false, "reconciled_at": null, "reconciled_by": null, "received_quantity": null, "reconciliation_notes": null}', '{"updated_at": "2026-06-16 15:17:43", "is_reconciled": true, "reconciled_at": "2026-06-16 15:17:43", "reconciled_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "received_quantity": 2, "reconciliation_notes": "Testing"}', '["received_quantity", "is_reconciled", "reconciled_at", "reconciled_by", "reconciliation_notes", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-06-16 15:17:43', '2026-06-16 15:17:43'),
('019eeb8f-a23d-7290-9047-2a85b52e9dd9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\Warranty', '019e6a0d-9376-71c8-b439-a5bf08fcecc1', '{"updated_at": "2026-05-31T09:14:10.000000Z", "claim_history": [{"date": null, "status": null, "description": null}, {"date": "2026-05-29", "status": "claimed", "description": "Done"}], "coverage_level": "full", "covered_components": []}', '{"updated_at": "2026-06-21 23:31:59", "claim_history": "[{\\"date\\":null,\\"status\\":null,\\"description\\":null},{\\"date\\":\\"2026-05-29\\",\\"status\\":\\"approved\\",\\"description\\":\\"Done\\"}]", "coverage_level": "full", "covered_components": "[{\\"component\\":\\"Hard Disk (SSD NVMe)\\"}]"}', '["coverage_level", "covered_components", "claim_history", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on Warranty', NULL, '2026-06-21 23:31:59', '2026-06-21 23:31:59'),
('019f02f5-5e99-72a3-860e-679357139b57', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5e8f-73c0-9ff6-72eb777a4a22', NULL, '{"id": "019f02f5-5e8f-73c0-9ff6-72eb777a4a22", "name": "Power Supply 1", "model": "H750P-01", "status": "operational", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"installed_by\\":\\"Tech Team A\\",\\"rack\\":\\"R1\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "H750P", "install_date": "2024-02-05 00:00:00", "manufacturer": "Dell", "serial_number": "PSU-SRV001-01", "specifications": "{\\"wattage\\":750,\\"efficiency\\":\\"94%\\",\\"input_voltage\\":\\"100-240V\\"}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-05 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f02f5-5eab-71f5-a53e-7737df9b6dc2', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5ea9-70c9-99d5-4915f648e037', NULL, '{"id": "019f02f5-5ea9-70c9-99d5-4915f648e037", "name": "Power Supply 2", "model": "H750P-02", "status": "operational", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"installed_by\\":\\"Tech Team A\\",\\"rack\\":\\"R1\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "H750P", "install_date": "2024-02-05 00:00:00", "manufacturer": "Dell", "serial_number": "PSU-SRV001-02", "specifications": "{\\"wattage\\":750,\\"efficiency\\":\\"94%\\",\\"input_voltage\\":\\"100-240V\\"}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-05 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f02f5-5eb3-72e6-bfdc-885a9d9d9b6f', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5eb1-7171-87e6-cd6aa21fb26a', NULL, '{"id": "019f02f5-5eb1-7171-87e6-cd6aa21fb26a", "name": "RAID Controller", "model": "MegaRAID 9560-16i", "status": "degraded", "asset_id": "019e1d6b-6736-73fa-a907-f28b79c33491", "metadata": "{\\"notes\\":\\"One drive is rebuilding\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "9560-16i", "install_date": "2024-02-07 00:00:00", "manufacturer": "Broadcom", "serial_number": "RAID-SRV001-01", "specifications": "{\\"interface\\":\\"PCIe 4.0 x8\\",\\"cache\\":\\"4GB\\",\\"supported_drives\\":16}", "component_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "warranty_end_date": "2027-02-07 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f02f5-5ebb-73d2-b8d1-12e6fc1a135a', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5eb8-7395-8914-4f4edb115029', NULL, '{"id": "019f02f5-5eb8-7395-8914-4f4edb115029", "name": "Network Line Card 1", "model": "C9300-48U", "status": "operational", "asset_id": "019e1d6b-6749-727f-ad3d-b86a53dbc1fe", "metadata": "{\\"slot\\":\\"A1\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "C9300-48U", "install_date": "2023-11-10 00:00:00", "manufacturer": "Cisco", "serial_number": "NC-SW001-01", "specifications": "{\\"ports\\":48,\\"port_speed\\":\\"1Gbps\\",\\"interface\\":\\"SFP+\\"}", "component_type_id": "019e1d6b-66e5-7388-9bd5-e06812ae0464", "warranty_end_date": "2026-11-10 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f02f5-5ec5-7223-ba5c-9932585ec7a0', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5ec2-707f-9cbc-bb1a0147e0fa', NULL, '{"id": "019f02f5-5ec2-707f-9cbc-bb1a0147e0fa", "name": "Memory Module", "model": "FURY Beast DDR5", "status": "operational", "asset_id": "019e1d6b-674e-736f-bdaf-9031663cfa6a", "metadata": "{\\"slot\\":\\"DIMM A1\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "KF552C40BB-32", "install_date": "2024-03-25 00:00:00", "manufacturer": "Kingston", "serial_number": "MEM-WS101-01", "specifications": "{\\"capacity\\":32,\\"capacity_unit\\":\\"GB\\",\\"speed\\":\\"5200MT\\\\/s\\",\\"type\\":\\"DDR5\\"}", "component_type_id": "019e1d6b-66e1-726a-866c-e78299431a75", "warranty_end_date": "2027-03-25 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f02f5-5ecf-7375-94c5-3eaf3af6876e', NULL, NULL, NULL, 'created', 'App\\Models\\V1\\AssetComponent', '019f02f5-5ecc-730d-aa65-94eed91e751d', NULL, '{"id": "019f02f5-5ecc-730d-aa65-94eed91e751d", "name": "SD-WAN Module", "model": "PA-440-SDW", "status": "operational", "asset_id": "019e1d6b-6752-7108-b423-7377f09ee8b1", "metadata": "{\\"license\\":\\"Active\\"}", "created_at": "2026-06-26 12:34:22", "updated_at": "2026-06-26 12:34:22", "part_number": "PA-440-SDW", "install_date": "2024-04-12 00:00:00", "manufacturer": "Palo Alto", "serial_number": "SDW-FW001-01", "specifications": "{\\"throughput\\":\\"2Gbps\\",\\"supported_sessions\\":500000}", "component_type_id": "019e1d6b-66e8-7081-a085-a27436d650c6", "warranty_end_date": "2027-04-12 00:00:00"}', '["asset_id", "component_type_id", "name", "manufacturer", "model", "serial_number", "part_number", "specifications", "status", "install_date", "warranty_end_date", "metadata", "id", "updated_at", "created_at"]', '127.0.0.1', 'Symfony', NULL, NULL, 'created on AssetComponent', NULL, '2026-06-26 12:34:22', '2026-06-26 12:34:22'),
('019f3c05-4e49-70c3-90c3-502e43531d48', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019e1d6b-6781-7284-a552-72c44fcb45ee', '{"quantity_on_hand": 2, "quantity_available": 2}', '{"quantity_on_hand": 1, "quantity_available": 1}', '["quantity_on_hand", "quantity_available"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e81-714b-9ae2-e4f486ef1eb3', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'created', 'App\\Models\\V1\\InventoryStock', '019f3c05-4e80-7155-b0ae-4ed244eeed21', NULL, '{"id": "019f3c05-4e80-7155-b0ae-4ed244eeed21", "unit_cost": "12000.00", "created_at": "2026-07-07 14:30:08", "updated_at": "2026-07-07 14:30:08", "warehouse_id": "019e1d6b-6713-7144-8369-218ea138033c", "asset_type_id": "019e1d6b-66da-7143-b336-13cc5512c39d", "reorder_point": 0, "quantity_on_hand": 0, "reorder_quantity": 0, "quantity_reserved": 0, "quantity_available": 0}', '["warehouse_id", "asset_type_id", "quantity_on_hand", "quantity_reserved", "quantity_available", "reorder_point", "reorder_quantity", "unit_cost", "id", "updated_at", "created_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'created on InventoryStock', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e84-733b-850a-f9eda66ce7ca', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryStock', '019f3c05-4e80-7155-b0ae-4ed244eeed21', '{"quantity_on_hand": 0, "quantity_available": 0}', '{"quantity_on_hand": 1, "quantity_available": 1}', '["quantity_on_hand", "quantity_available"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryStock', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e90-72dc-82fb-0822c9e62ac8', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ecca5-38c5-7101-840b-5aa6d834a383', '{"status": "in_transit", "updated_at": "2026-06-21T11:25:20.000000Z", "received_at": null, "received_by": null, "actual_delivery_date": null}', '{"status": "completed", "updated_at": "2026-07-07 14:30:08", "received_at": "2026-07-07 14:30:08", "received_by": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "actual_delivery_date": "2026-07-07 14:30:08"}', '["status", "actual_delivery_date", "received_by", "received_at", "updated_at"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e93-7066-99b9-43e48f5a0b54', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', 'updated', 'App\\Models\\V1\\InventoryTransfer', '019ecca5-38c5-7101-840b-5aa6d834a383', '{"received_quantity": null}', '{"received_quantity": 1}', '["received_quantity"]', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', NULL, NULL, 'updated on InventoryTransfer', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08');

INSERT INTO `departments` (`id`, `parent_department_id`, `name`, `code`, `head_user_id`, `budget_allocation`, `cost_center`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-61e3-7275-97f2-ede4f2b9333f', NULL, 'Information Technology', 'IT', '019e1d6b-66cb-735f-9274-66277289d546', NULL, 'CC-1001', 1, '2026-05-12 18:20:37', '2026-05-13 19:05:07', NULL),
('019e1d6b-61e7-7175-8cd7-6452d16ab547', '019e1d6b-61e3-7275-97f2-ede4f2b9333f', 'Network Operations', 'NETOPS', NULL, NULL, 'CC-1002', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61eb-731b-908b-51876779335a', '019e1d6b-61e3-7275-97f2-ede4f2b9333f', 'Software Development', 'DEV', NULL, NULL, 'CC-1003', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61ee-70f4-a2e7-b2e6ef412acd', NULL, 'Facilities Management', 'FAC', NULL, NULL, 'CC-2001', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61f2-7123-93f7-0cdacdfed367', NULL, 'Procurement', 'PROC', NULL, NULL, 'CC-3001', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61f5-72b3-8013-222d622560d6', NULL, 'Finance', 'FIN', NULL, NULL, 'CC-4001', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61f8-7073-960c-be45f978c229', NULL, 'Human Resources', 'HR', NULL, NULL, 'CC-5001', 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL);

INSERT INTO `depreciation_schedules` (`id`, `asset_id`, `method`, `purchase_cost`, `salvage_value`, `useful_life_months`, `monthly_depreciation`, `start_date`, `end_date`, `yearly_schedule`, `accumulated_depreciation`, `current_book_value`, `is_active`, `created_at`, `updated_at`) VALUES 
('019e1d6b-673e-73c0-959f-661f645014d1', '019e1d6b-6736-73fa-a907-f28b79c33491', 'straight_line', 12500.00, 1000.00, 60, 191.67, '2024-02-01', '2029-02-01', NULL, 383.34, 12500.00, 1, '2026-05-12 18:20:38', '2026-06-18 10:39:16'),
('019e2cfa-e7cd-7107-9e36-cae027118474', '019e1d6b-6743-7170-9335-a3fa2d491e13', 'straight_line', 11000.00, 0.00, 60, 183.33, '2024-02-10', '2029-02-10', NULL, 0.00, 11000.00, 1, '2026-05-15 18:51:41', '2026-05-19 17:38:16'),
('019e362c-a425-704f-9e60-55669b36978b', '019e1d6b-6736-73fa-a907-f28b79c33491', 'straight_line', 12500.00, 1000.00, 60, 191.67, '2024-02-01', '2029-02-01', NULL, 0.00, 12500.00, 1, '2026-05-17 13:42:35', '2026-05-17 13:42:35'),
('019e3639-fa3b-71ca-8c4a-7e4d907b8eb6', '019e1d6b-6752-7108-b423-7377f09ee8b1', 'straight_line', 3800.00, 0.00, 60, 63.33, '2024-04-05', '2029-04-05', NULL, 0.00, 3800.00, 1, '2026-05-17 13:57:09', '2026-05-28 09:25:46'),
('019e4016-8abd-738c-948f-2a053bdd6283', '019e3c51-30f4-70f4-a45d-3637111a6c30', 'straight_line', 155000.00, 0.00, 36, 4305.56, '2026-05-18', '2029-05-18', NULL, 0.00, 155000.00, 1, '2026-05-19 16:24:39', '2026-05-28 09:25:52'),
('019e401b-1fc5-72a2-a6df-00cc469cf098', '019e1d6b-674e-736f-bdaf-9031663cfa6a', 'declining_balance', 1600.00, 0.00, 60, 133.33, '2024-03-20', '2029-03-20', NULL, 266.66, 1333.34, 1, '2026-05-19 16:29:39', '2026-06-14 17:56:59'),
('019e405a-0a1c-7252-b5e8-64d51ca4e138', '019e1d6b-6749-727f-ad3d-b86a53dbc1fe', 'straight_line', 5000.00, 0.00, 60, 83.33, '2023-11-01', '2028-11-01', NULL, 0.00, 5000.00, 1, '2026-05-19 17:38:23', '2026-05-28 09:25:38'),
('019ec645-69b7-70d3-bf60-6fa546c52e55', '019ec0c3-d67b-739b-9f83-4e3e98a30893', 'straight_line', 35000.00, 10000.00, 24, 1041.67, '2026-06-13', '2028-06-13', NULL, 2083.34, 32916.66, 1, '2026-06-14 17:44:58', '2026-06-14 17:56:59'),
('019ec64f-3cdc-70fc-a002-4e4876ef919e', '019e79b5-d895-73dd-8570-ececfa4586ed', 'straight_line', 45000.00, 15000.00, 24, 1250.00, '2026-06-10', '2028-06-10', NULL, 1250.00, 43750.00, 1, '2026-06-14 17:55:42', '2026-06-14 17:56:59');

INSERT INTO `failed_jobs` (`id`, `uuid`, `connection`, `queue`, `payload`, `exception`, `failed_at`) VALUES (1, '31d1805d-6acf-4537-82b9-3080ecc90f5d', 'database', 'default', '{"uuid":"31d1805d-6acf-4537-82b9-3080ecc90f5d","displayName":"App\\\\Jobs\\\\CheckReorderPoints","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\CheckReorderPoints","command":"O:27:\\"App\\\\Jobs\\\\CheckReorderPoints\\":0:{}","batchId":null},"createdAt":1781465400,"delay":null}', 'PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column ''asset_type_id'' in ''field list'' in /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php:47
Stack trace:
#0 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(47): PDO->prepare()
#1 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Connection.php(830): Illuminate\\Database\\MySqlConnection->{closure:Illuminate\\Database\\MySqlConnection::insert():42}()
#2 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Connection.php(797): Illuminate\\Database\\Connection->runQueryCallback()
#3 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(42): Illuminate\\Database\\Connection->run()
#4 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php(4164): Illuminate\\Database\\MySqlConnection->insert()
#5 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(2271): Illuminate\\Database\\Query\\Builder->insert()
#6 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1587): Illuminate\\Database\\Eloquent\\Builder->__call()
#7 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1380): Illuminate\\Database\\Eloquent\\Model->performInsert()
#8 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(1225): Illuminate\\Database\\Eloquent\\Model->save()
#9 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Support/helpers.php(393): Illuminate\\Database\\Eloquent\\Builder->{closure:Illuminate\\Database\\Eloquent\\Builder::create():1224}()
#10 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(1224): tap()
#11 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Support/Traits/ForwardsCalls.php(23): Illuminate\\Database\\Eloquent\\Builder->create()
#12 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(2807): Illuminate\\Database\\Eloquent\\Model->forwardCallTo()
#13 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(2823): Illuminate\\Database\\Eloquent\\Model->__call()
#14 /home/eeraj/Desktop/projects/ims/app/Services/V1/AlertService.php(13): Illuminate\\Database\\Eloquent\\Model::__callStatic()
#15 /home/eeraj/Desktop/projects/ims/app/Services/V1/AlertService.php(21): App\\Services\\V1\\AlertService::create()
#16 /home/eeraj/Desktop/projects/ims/app/Listeners/SendLowStockAlert.php(14): App\\Services\\V1\\AlertService::lowStock()
#17 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(519): App\\Listeners\\SendLowStockAlert->handle()
#18 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(329): Illuminate\\Events\\Dispatcher->{closure:Illuminate\\Events\\Dispatcher::createClassListener():512}()
#19 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(309): Illuminate\\Events\\Dispatcher->invokeListeners()
#20 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/helpers.php(505): Illuminate\\Events\\Dispatcher->dispatch()
#21 /home/eeraj/Desktop/projects/ims/app/Jobs/CheckReorderPoints.php(30): event()
#22 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): App\\Jobs\\CheckReorderPoints->handle()
#23 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()
#24 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure()
#25 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod()
#26 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Container.php(799): Illuminate\\Container\\BoundMethod::call()
#27 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(136): Illuminate\\Container\\Container->call()
#28 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}()
#29 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}()
#30 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then()
#31 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(153): Illuminate\\Bus\\Dispatcher->dispatchNow()
#32 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():146}()
#33 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}()
#34 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(146): Illuminate\\Pipeline\\Pipeline->then()
#35 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(84): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware()
#36 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Jobs/Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call()
#37 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(553): Illuminate\\Queue\\Jobs\\Job->fire()
#38 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(499): Illuminate\\Queue\\Worker->process()
#39 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(245): Illuminate\\Queue\\Worker->runJob()
#40 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(149): Illuminate\\Queue\\Worker->daemon()
#41 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(132): Illuminate\\Queue\\Console\\WorkCommand->runWorker()
#42 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()
#43 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()
#44 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure()
#45 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod()
#46 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Container.php(799): Illuminate\\Container\\BoundMethod::call()
#47 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Console/Command.php(280): Illuminate\\Container\\Container->call()
#48 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Command/Command.php(284): Illuminate\\Console\\Command->execute()
#49 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Console/Command.php(249): Symfony\\Component\\Console\\Command\\Command->run()
#50 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(1144): Illuminate\\Console\\Command->run()
#51 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(379): Symfony\\Component\\Console\\Application->doRunCommand()
#52 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(218): Symfony\\Component\\Console\\Application->doRun()
#53 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(198): Symfony\\Component\\Console\\Application->run()
#54 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle()
#55 /home/eeraj/Desktop/projects/ims/artisan(16): Illuminate\\Foundation\\Application->handleCommand()
#56 {main}

Next Illuminate\\Database\\QueryException: SQLSTATE[42S22]: Column not found: 1054 Unknown column ''asset_type_id'' in ''field list'' (Connection: mysql, Host: localhost, Port: 3306, Database: ims, SQL: insert into `alerts` (`status`, `triggered_at`, `asset_type_id`, `alert_type`, `severity`, `title`, `message`, `id`, `updated_at`, `created_at`) values (active, 2026-06-15 00:00:00, 019e1d6b-66e1-726a-866c-e78299431a75, low_stock, high, Low Stock Alert, Stock for Desktop Computer is below reorder point., 019ec79c-c688-71db-8966-2c6fe756e591, 2026-06-15 00:00:00, 2026-06-15 00:00:00)) in /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Connection.php:841
Stack trace:
#0 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Connection.php(797): Illuminate\\Database\\Connection->runQueryCallback()
#1 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(42): Illuminate\\Database\\Connection->run()
#2 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php(4164): Illuminate\\Database\\MySqlConnection->insert()
#3 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(2271): Illuminate\\Database\\Query\\Builder->insert()
#4 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1587): Illuminate\\Database\\Eloquent\\Builder->__call()
#5 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1380): Illuminate\\Database\\Eloquent\\Model->performInsert()
#6 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(1225): Illuminate\\Database\\Eloquent\\Model->save()
#7 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Support/helpers.php(393): Illuminate\\Database\\Eloquent\\Builder->{closure:Illuminate\\Database\\Eloquent\\Builder::create():1224}()
#8 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(1224): tap()
#9 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Support/Traits/ForwardsCalls.php(23): Illuminate\\Database\\Eloquent\\Builder->create()
#10 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(2807): Illuminate\\Database\\Eloquent\\Model->forwardCallTo()
#11 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(2823): Illuminate\\Database\\Eloquent\\Model->__call()
#12 /home/eeraj/Desktop/projects/ims/app/Services/V1/AlertService.php(13): Illuminate\\Database\\Eloquent\\Model::__callStatic()
#13 /home/eeraj/Desktop/projects/ims/app/Services/V1/AlertService.php(21): App\\Services\\V1\\AlertService::create()
#14 /home/eeraj/Desktop/projects/ims/app/Listeners/SendLowStockAlert.php(14): App\\Services\\V1\\AlertService::lowStock()
#15 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(519): App\\Listeners\\SendLowStockAlert->handle()
#16 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(329): Illuminate\\Events\\Dispatcher->{closure:Illuminate\\Events\\Dispatcher::createClassListener():512}()
#17 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Events/Dispatcher.php(309): Illuminate\\Events\\Dispatcher->invokeListeners()
#18 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/helpers.php(505): Illuminate\\Events\\Dispatcher->dispatch()
#19 /home/eeraj/Desktop/projects/ims/app/Jobs/CheckReorderPoints.php(30): event()
#20 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): App\\Jobs\\CheckReorderPoints->handle()
#21 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()
#22 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure()
#23 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod()
#24 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Container.php(799): Illuminate\\Container\\BoundMethod::call()
#25 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(136): Illuminate\\Container\\Container->call()
#26 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}()
#27 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}()
#28 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then()
#29 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(153): Illuminate\\Bus\\Dispatcher->dispatchNow()
#30 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():146}()
#31 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}()
#32 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(146): Illuminate\\Pipeline\\Pipeline->then()
#33 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(84): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware()
#34 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Jobs/Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call()
#35 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(553): Illuminate\\Queue\\Jobs\\Job->fire()
#36 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(499): Illuminate\\Queue\\Worker->process()
#37 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(245): Illuminate\\Queue\\Worker->runJob()
#38 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(149): Illuminate\\Queue\\Worker->daemon()
#39 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(132): Illuminate\\Queue\\Console\\WorkCommand->runWorker()
#40 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()
#41 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()
#42 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure()
#43 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod()
#44 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Container/Container.php(799): Illuminate\\Container\\BoundMethod::call()
#45 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Console/Command.php(280): Illuminate\\Container\\Container->call()
#46 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Command/Command.php(284): Illuminate\\Console\\Command->execute()
#47 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Console/Command.php(249): Symfony\\Component\\Console\\Command\\Command->run()
#48 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(1144): Illuminate\\Console\\Command->run()
#49 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(379): Symfony\\Component\\Console\\Application->doRunCommand()
#50 /home/eeraj/Desktop/projects/ims/vendor/symfony/console/Application.php(218): Symfony\\Component\\Console\\Application->doRun()
#51 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(198): Symfony\\Component\\Console\\Application->run()
#52 /home/eeraj/Desktop/projects/ims/vendor/laravel/framework/src/Illuminate/Foundation/Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle()
#53 /home/eeraj/Desktop/projects/ims/artisan(16): Illuminate\\Foundation\\Application->handleCommand()
#54 {main}', '2026-06-15 00:00:00');

INSERT INTO `inventory_stocks` (`id`, `warehouse_id`, `asset_type_id`, `quantity_on_hand`, `quantity_reserved`, `quantity_available`, `minimum_quantity`, `maximum_quantity`, `reorder_point`, `reorder_quantity`, `max_stock_level`, `unit_cost`, `bin_location`, `aisle`, `metadata`, `created_at`, `updated_at`, `reservation_expires_at`) VALUES 
('019e1d6b-6772-73bd-9f72-f677c2475a12', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66ed-731c-9377-d4e3cbb0ae3d', 8, 0, 8, 0, NULL, 2, 3, NULL, 12000.00, NULL, NULL, '[]', '2026-05-12 18:20:38', '2026-05-16 17:58:10', NULL),
('019e1d6b-677b-720b-957d-30d675816c64', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66e1-726a-866c-e78299431a75', 25, 5, 20, 0, NULL, 30, 10, NULL, 1500.00, NULL, NULL, '[]', '2026-05-12 18:20:38', '2026-06-15 23:27:20', NULL),
('019e1d6b-6781-7284-a552-72c44fcb45ee', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66da-7143-b336-13cc5512c39d', 1, 0, 1, 0, NULL, 1, 2, NULL, 12000.00, NULL, NULL, NULL, '2026-05-12 18:20:38', '2026-07-07 14:30:08', NULL),
('019e1d6b-6787-70ed-bcfb-9fd2180cea86', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66e5-7388-9bd5-e06812ae0464', 3, 0, 3, 0, NULL, 1, 2, NULL, 4500.00, NULL, NULL, NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38', NULL),
('019e79b7-4a82-737c-8ccd-900523a8fb6f', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e79af-4c60-71a6-94ab-e10f53f15c5f', 10, 0, 0, 2, 20, 5, 5, 20, 45000.00, NULL, NULL, '[]', '2026-05-30 20:58:35', '2026-05-30 21:03:25', NULL),
('019ec7e3-2318-7296-90de-1be91b047346', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66e1-726a-866c-e78299431a75', 2, 0, 2, 0, NULL, 0, 0, NULL, 1500.00, NULL, NULL, NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52', NULL),
('019f3c05-4e80-7155-b0ae-4ed244eeed21', '019e1d6b-6713-7144-8369-218ea138033c', '019e1d6b-66da-7143-b336-13cc5512c39d', 1, 0, 1, 0, NULL, 0, 0, NULL, 12000.00, NULL, NULL, NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08', NULL);

INSERT INTO `inventory_transactions` (`id`, `warehouse_id`, `asset_type_id`, `transaction_type`, `quantity`, `quantity_before`, `quantity_after`, `from_warehouse_id`, `to_warehouse_id`, `asset_id`, `work_order_id`, `procurement_order_id`, `transfer_id`, `reference_number`, `reason`, `transaction_data`, `performed_by`, `transaction_at`, `created_at`, `updated_at`) VALUES 
('019e2c6a-1f11-7286-b7c0-11cb6779727f', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66da-7143-b336-13cc5512c39d', 'receive', 1, 5, 6, NULL, NULL, NULL, NULL, '019e1d6b-6790-72d2-a9a0-eb8c3bb2dfdb', NULL, 'PO-2024-001', 'Procurement order receipt', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-15 16:13:32', '2026-05-15 16:13:32', '2026-05-15 16:13:32'),
('019e2c6f-c691-7290-8fcf-2c65293f1076', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66da-7143-b336-13cc5512c39d', 'receive', 1, 6, 7, NULL, NULL, NULL, NULL, '019e1d6b-6790-72d2-a9a0-eb8c3bb2dfdb', NULL, 'PO-2024-001', 'Procurement order receipt', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-15 16:19:43', '2026-05-15 16:19:43', '2026-05-15 16:19:43'),
('019e2c7c-eceb-7079-a576-323176fa07b4', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66da-7143-b336-13cc5512c39d', 'receive', 1, 7, 8, NULL, NULL, NULL, NULL, '019e1d6b-6790-72d2-a9a0-eb8c3bb2dfdb', NULL, 'PO-2024-001', 'Procurement order receipt', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-15 16:34:05', '2026-05-15 16:34:05', '2026-05-15 16:34:05'),
('019ebb88-00b6-7073-bfd7-09ce73382813', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66e1-726a-866c-e78299431a75', 'receive', 2, 20, 22, NULL, NULL, NULL, NULL, NULL, NULL, '1001', 'Movement', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-12 15:41:53', '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
('019ebb89-ccfe-70ac-9492-f2a3d80d395f', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66e1-726a-866c-e78299431a75', 'issue', 2, 22, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Movement', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-12 15:43:50', '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
('019ec240-117e-7045-8057-d81213dfd5a8', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66e1-726a-866c-e78299431a75', 'receive', 7, 20, 27, NULL, NULL, NULL, NULL, NULL, NULL, 'TR-01321', 'Movement', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-13 23:00:39', '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
('019ec7e3-2302-72e2-9df2-df8d09532279', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66e1-726a-866c-e78299431a75', 'issue', 2, 27, 25, NULL, NULL, NULL, NULL, NULL, '019ec7bb-2f83-7147-a090-2d248f5ec535', NULL, 'Transfer to warehouse Data Center Spares', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-15 01:16:52', '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019ec7e3-231d-73d3-994d-c65bdc698dde', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66e1-726a-866c-e78299431a75', 'receive', 2, 0, 2, NULL, NULL, NULL, NULL, NULL, '019ec7bb-2f83-7147-a090-2d248f5ec535', NULL, 'Transfer from warehouse Main Warehouse', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-15 01:16:52', '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('019f3c05-4e51-71df-8930-e729428f5172', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66da-7143-b336-13cc5512c39d', 'issue', 1, 2, 1, NULL, NULL, NULL, NULL, NULL, '019ecca5-38c5-7101-840b-5aa6d834a383', NULL, 'Transfer to warehouse Repair Depot', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-07-07 14:30:08', '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('019f3c05-4e86-71e3-82ef-f91a21a69973', '019e1d6b-6713-7144-8369-218ea138033c', '019e1d6b-66da-7143-b336-13cc5512c39d', 'receive', 1, 0, 1, NULL, NULL, NULL, NULL, NULL, '019ecca5-38c5-7101-840b-5aa6d834a383', NULL, 'Transfer from warehouse Data Center Spares', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-07-07 14:30:08', '2026-07-07 14:30:08', '2026-07-07 14:30:08');

INSERT INTO `inventory_transfers` (`id`, `from_warehouse_id`, `to_warehouse_id`, `asset_type_id`, `quantity`, `received_quantity`, `status`, `reason`, `requested_by`, `approved_by`, `approved_at`, `tracking_number`, `expected_delivery_date`, `actual_delivery_date`, `transfer_cost`, `carrier`, `received_by`, `received_at`, `is_reconciled`, `reconciled_at`, `reconciled_by`, `reconciliation_notes`, `notes`, `chain_of_custody`, `metadata`, `created_at`, `updated_at`) VALUES 
('019ec7bb-2f83-7147-a090-2d248f5ec535', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-66e1-726a-866c-e78299431a75', 2, 2, 'completed', 'Testing', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-15 00:40:58', '234sdfasf', '2026-06-20', '2026-06-15', NULL, 'Shipper', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-15 01:16:52', 1, '2026-06-16 15:17:43', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Testing', NULL, NULL, NULL, '2026-06-15 00:33:13', '2026-06-16 15:17:43'),
('019ecca5-38c5-7101-840b-5aa6d834a383', '019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-6713-7144-8369-218ea138033c', '019e1d6b-66da-7143-b336-13cc5512c39d', 1, 1, 'completed', 'asdfasdfads', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-06-16 14:46:44', NULL, '2026-06-16', '2026-07-07', NULL, NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-07-07 14:30:08', 0, NULL, NULL, NULL, NULL, '[{"notes": null, "action": "Approved", "user_id": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "timestamp": "2026-06-16T10:16:44.020696Z", "user_name": "Admin User"}, {"notes": "Tracking: ", "action": "In Transit", "user_id": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "timestamp": "2026-06-21T11:25:20.276086Z", "user_name": "Admin User"}, {"notes": "Received at destination", "action": "Completed", "user_id": "019e1d6b-66ac-71d4-852f-c20f798be9d9", "timestamp": "2026-07-07T10:00:08.596989Z", "user_name": "Admin User"}]', NULL, '2026-06-15 23:27:20', '2026-07-07 14:30:08'),
('019ecca5-38d4-72c5-a082-007934c31ec8', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-6713-7144-8369-218ea138033c', '019e1d6b-66e1-726a-866c-e78299431a75', 2, NULL, 'pending', 'asdfasdfads', '019e1d6b-66ac-71d4-852f-c20f798be9d9', NULL, NULL, NULL, '2026-06-16', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-15 23:27:20', '2026-06-15 23:27:20');

INSERT INTO `inventory_warehouses` (`id`, `location_id`, `name`, `code`, `type`, `address`, `contact_info`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', 'Main Warehouse', 'WH-MAIN', 'main', '{"Address": "11th Street"}', '[]', 1, '2026-05-12 18:20:38', '2026-05-15 14:18:32', NULL),
('019e1d6b-670d-72f8-a30a-82abcc264a52', '019e1d6b-61d4-7328-a77b-377a559d3094', 'Data Center Spares', 'DC-SPARE', 'satellite', NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38', NULL),
('019e1d6b-6711-7301-a32f-cf16f77a2b6a', '019e1d6b-61d4-7328-a77b-377a559d3094', 'Quarantine Zone', 'QUAR-01', 'quarantine', NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38', NULL),
('019e1d6b-6713-7144-8369-218ea138033c', '019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', 'Repair Depot', 'REPAIR-01', 'repair', NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38', NULL);

INSERT INTO `license_allocations` (`id`, `license_id`, `asset_id`, `user_id`, `allocated_at`, `revoked_at`, `status`, `notes`, `created_at`, `updated_at`) VALUES 
('019e3c83-c5ff-714b-a4d5-1862df31b013', '019e3c77-e9ee-70d6-af74-c0e2235409c7', NULL, '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', '2026-05-18', '2026-05-21', 'revoked', 'Allocate to him', '2026-05-18 19:15:29', '2026-05-21 10:52:25'),
('019e4934-99b5-7089-815b-e46333248bb6', '019e3c77-e9ee-70d6-af74-c0e2235409c7', NULL, '019e1d6b-66ac-71d4-852f-c20f798be9d9', '2026-05-21', '2026-05-21', 'revoked', 'Testing', '2026-05-21 10:54:04', '2026-05-21 10:54:17');

INSERT INTO `locations` (`id`, `parent_location_id`, `name`, `code`, `type`, `address_line_1`, `address_line_2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `metadata`, `contact_info`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-61d0-73b6-9d54-29fd39668ab6', NULL, 'Global Headquarters', 'HQ-001', 'headquarters', NULL, NULL, 'Kabul', 'Kabul', '1001', 'AFG', NULL, NULL, '[]', '[]', 1, '2026-05-12 18:20:37', '2026-06-03 22:03:18', NULL),
('019e1d6b-61d4-7328-a77b-377a559d3094', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 'East Coast Data Center', 'DC-01', 'data_center', NULL, NULL, 'Ashburn', 'VA', NULL, 'USA', NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61d7-7020-bcf5-2dba4dd8f08f', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 'West Coast Data Center', 'DC-02', 'data_center', NULL, NULL, 'Santa Clara', 'CA', NULL, 'USA', NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61db-70e9-911c-c3a4b9ae2f4b', '019e1d6b-61d0-73b6-9d54-29fd39668ab6', 'Chicago Warehouse', 'WH-01', 'warehouse', NULL, NULL, 'Chicago', 'IL', NULL, 'USA', NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-61dd-7252-b30c-87ef0306f3a0', NULL, 'EMEA Regional Office', 'EMEA-01', 'regional_office', NULL, NULL, 'London', NULL, NULL, 'GB', NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL);

INSERT INTO `maintenance_parts` (`id`, `maintenance_record_id`, `part_name`, `part_number`, `quantity`, `unit_cost`, `total_cost`, `created_at`, `updated_at`) VALUES ('a8eb1c07-1b20-4431-a2be-bfb119685fbd', '019e2291-b283-7030-989c-88d7373ac1a6', 'Unknown', NULL, 423, 69.00, 29187.00, '2026-05-30 15:41:54', '2026-05-30 15:41:54');

INSERT INTO `maintenance_records` (`id`, `asset_id`, `work_order_id`, `type`, `status`, `description`, `findings`, `actions_taken`, `costs`, `total_cost`, `performed_by`, `vendor_id`, `scheduled_at`, `started_at`, `completed_at`, `downtime_minutes`, `checklist_results`, `attachments`, `next_maintenance_date`, `created_at`, `updated_at`) VALUES ('019e2291-b283-7030-989c-88d7373ac1a6', '019e1d6b-6743-7170-9335-a3fa2d491e13', '019e1d6b-675b-73b3-9ae7-baec24650e84', 'preventive', 'completed', '<p>Magna corrupti, rati.</p>', 'RAM Issue', 'Replaced', '{"Tempore sapiente re": "Eos ipsum officia "}', 61.00, '019e1d6b-66ac-71d4-852f-c20f798be9d9', NULL, '1985-10-15 12:18:00', '2026-05-28 22:27:38', '2026-05-28 22:28:30', 180, '{"Recusandae Illo qui": "Est sit sunt corrup"}', '{"Inventore qui perfer": "Laborum Beatae qui "}', '2022-09-04', '2026-05-13 18:20:34', '2026-05-28 22:29:22');

INSERT INTO `media` (`id`, `model_type`, `model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `created_at`, `updated_at`) VALUES (1, 'App\\Models\\V1\\Asset', '019e1d6b-6743-7170-9335-a3fa2d491e13', '55ac6858-d3b6-42cf-95df-37e51309cb94', 'asset-photos', '1778578307729', '01KSNC7Y99ZN0DSSWM8X4BXA19.jpg', 'image/jpeg', 'local', 'local', 208964, '[]', '{"custom_headers": {"ContentType": "image/jpeg"}}', '[]', '[]', 1, '2026-05-27 23:18:08', '2026-05-27 23:18:08');

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES 
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_12_145825_create_asset_categories_table', 1),
(5, '2026_05_12_145941_create_locations_table', 1),
(6, '2026_05_12_150024_create_departments_table', 1),
(7, '2026_05_12_150412_create_vendors_table', 1),
(8, '2026_05_12_150443_create_racks_table', 1),
(9, '2026_05_12_150510_create_asset_types_table', 1),
(10, '2026_05_12_150549_create_inventory_warehouses_table', 1),
(11, '2026_05_12_150621_create_assets_table', 1),
(12, '2026_05_12_150801_alter_users_table', 1),
(13, '2026_05_12_150929_create_work_orders_table', 1),
(14, '2026_05_12_151002_create_inventory_stocks_table', 1),
(15, '2026_05_12_151023_create_asset_metrics_table', 1),
(16, '2026_05_12_151047_create_depreciation_schedules_table', 1),
(17, '2026_05_12_151223_create_sla_definitions_table', 1),
(18, '2026_05_12_151249_create_asset_dependencies_table', 1),
(19, '2026_05_12_151316_create_asset_assignments_table', 1),
(20, '2026_05_12_151351_create_tags_table', 1),
(21, '2026_05_12_151412_create_taggables_table', 1),
(22, '2026_05_12_151433_create_inventory_transactions_table', 1),
(23, '2026_05_12_151501_create_work_order_tasks_table', 1),
(24, '2026_05_12_151531_create_procurement_orders_table', 1),
(25, '2026_05_12_151555_create_software_licenses_table', 1),
(26, '2026_05_12_151623_create_license_allocations_table', 1),
(27, '2026_05_12_151644_create_procurement_items_table', 1),
(28, '2026_05_12_151713_create_network_ports_table', 1),
(29, '2026_05_12_151738_create_asset_components_table', 1),
(30, '2026_05_12_151838_create_asset_accessories_table', 1),
(31, '2026_05_12_151903_create_asset_lifecycle_events_table', 1),
(32, '2026_05_12_151924_create_warranties_table', 1),
(33, '2026_05_12_151950_create_maintenance_records_table', 1),
(34, '2026_05_12_152031_create_alerts_table', 1),
(35, '2026_05_12_152055_create_audit_logs_table', 1),
(36, '2026_05_12_152118_add_foreign_keys_to_users_and_others', 1),
(41, '2026_05_13_192333_create_activity_log_table', 4),
(42, '2026_05_13_192334_add_event_column_to_activity_log_table', 4),
(43, '2026_05_13_192335_add_batch_uuid_column_to_activity_log_table', 4),
(44, '2026_05_13_203342_create_notifications_table', 5),
(45, '2026_05_15_160617_add_default_warehouse_id_to_procurement_orders', 6),
(46, '2026_05_16_184322_create_disposal_requests_table', 7),
(47, '2026_05_16_191007_create_asset_transfers_table', 7),
(48, '2026_05_17_074706_create_inventory_transfers_table', 8),
(49, '2026_05_17_081414_create_stock_takes_table', 9),
(50, '2026_05_17_083448_create_stock_take_items_table', 9),
(51, '2026_05_17_170327_drop_unused_columns_from_asset_categories', 10),
(52, '2026_05_17_171744_drop_unused_columns_from_asset_components', 11),
(58, '2026_05_23_211944_create_media_table', 12),
(59, '2026_05_30_133354_remove_duplicate_fields_from_assets_table', 13),
(60, '2026_05_30_150813_add_inventory_constraints', 14),
(61, '2026_05_30_151326_remove_available_seats', 15),
(62, '2026_05_30_151358_add_license_constraints', 16),
(63, '2026_05_30_151649_add_procurement_constraints', 17),
(64, '2026_05_30_153823_create_maintenance_parts_table', 18),
(65, '2026_05_30_154017_migrate_parts_replaced_json', 19),
(66, '2026_05_30_154056_drop_parts_replaced_column', 19),
(67, '2026_05_30_154542_remove_network_configuration_feature', 20),
(68, '2026_05_30_155000_normalize_software_license_terms', 21),
(69, '2026_05_30_155116_migrate_license_terms_json', 21),
(70, '2026_05_30_155152_add_license_term_constraints', 21),
(71, '2026_05_30_155245_drop_license_terms_json', 21),
(72, '2026_05_30_161318_add_inventory_threshold_fields', 22),
(73, '2026_05_30_161428_add_inventory_threshold_constraints', 22),
(74, '2026_05_30_163304_add_tracking_type_to_categories', 23),
(75, '2026_05_30_175349_remove_rack_management_feature', 24),
(76, '2026_05_30_183743_remove_racks_and_modify_procurements_table', 25),
(77, '2026_05_30_184236_fix_cascade_and_foreign_keys_assets_table', 26),
(78, '2026_05_30_184553_add_missing_indexs_to_tables', 27),
(79, '2026_06_15_011123_add_transfer_id_to_inventory_transactions', 28),
(80, '2026_06_16_114959_add_chain_of_custody_to_inventory_transfers', 29),
(81, '2026_06_16_150902_add_reconciliation_fields_to_inventory_transfers', 30),
(82, '2026_06_16_154848_create_maintenance_templates_table', 31),
(83, '2026_06_16_154949_create_maintenance_schedules_table', 31),
(84, '2026_06_16_174007_create_backup_schedules_table', 32),
(85, '2026_06_16_174140_create_backup_jobs_table', 32),
(86, '2026_06_16_174157_create_recovery_tests_table', 32),
(87, '2026_06_16_174214_create_disaster_recovery_plans_table', 32);

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES 
('02d72a99-083a-4642-88ec-2b31c0c85aa7', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Asset Database Server 1 successfully transferred to Global Headquarters.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Transfer Completed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-17 19:57:40', '2026-05-17 19:57:40'),
('08611e71-3d98-49cc-9e17-9b262faed3fb', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('0e86a480-2d7e-4234-9284-8d0236b9851e', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec240-117e-7045-8057-d81213dfd5a8","view":"filament::components.button.index"}],"body":"RECEIVE: 7 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
('0f3bba64-9ecf-40de-8f95-eaeef7a357b5', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
('1e3c8020-e0a5-4aff-9173-bfcf28f9d4ed', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 155234.21729387","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 16:29:06', '2026-05-19 16:29:06'),
('1e89ce6b-6e76-4620-b625-052bb122349d', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer #019ecca5-38c5-7101-840b-5aa6d834a383 is -2.0000395588889 days overdue.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"\\u26a0\\ufe0f Transfer Delayed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
('24ed84bb-a2dc-4705-bcba-82ba5756e2ec', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Finance Manager PR-5560 - Current value: 35060.03342495","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('2652bbe2-0dbd-458e-97da-659143dfdf1a', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"IT Workstation - Current value: 5160.9753154557","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-10 22:44:50', '2026-06-10 22:44:50'),
('2d3d13f0-cce8-4ec7-81b0-de9161077009', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
('2e219b89-ead3-42f6-b7e7-166d1a4347e2', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Asset Database Server 1 transfer to West Coast Data Center has been approved.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Transfer Approved","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-06 23:22:29', '2026-07-06 23:22:29'),
('30485274-13a4-4eae-8c07-4225e3ee27df', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Rack Server","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('31a43040-f920-43e6-b0f3-f1a9d2cc5318', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Rack Server","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('3270f592-9ef2-4850-9d07-800406687b08', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer for asset Core Switch was cancelled. Reason: No Reason\\\\","color":null,"duration":"persistent","icon":"heroicon-o-x-circle","iconColor":"danger","status":"danger","title":"Transfer Cancelled","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-28 10:28:00', '2026-05-28 10:28:00'),
('32b0062f-649a-420b-a943-917e87ae7c69', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec7e3-2302-72e2-9df2-df8d09532279","view":"filament::components.button.index"}],"body":"ISSUE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('3449c9b6-7be9-4f53-863b-930ab0604129', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ebb88-00b6-7073-bfd7-09ce73382813","view":"filament::components.button.index"}],"body":"RECEIVE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
('34aaff41-e9d4-4711-9dfe-c3b57150cb01', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ebb88-00b6-7073-bfd7-09ce73382813","view":"filament::components.button.index"}],"body":"RECEIVE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-12 15:41:53', '2026-06-12 15:41:53'),
('38953c14-ef85-490d-9364-65793bde532b', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 17804.350301587","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-21 21:48:08', '2026-05-21 21:48:08'),
('389d8429-e57a-4376-98ab-44af43173414', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Graphic Designer Workstation Laptop - Current value: 45196.994860635","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('3ac4de81-4e9a-4e3e-9251-9771a480d763', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Asset Database Server 1 transfer to Global Headquarters has been approved.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Transfer Approved","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-17 19:55:03', '2026-05-17 19:55:03'),
('3ad76546-fdaf-4cc1-a68f-076886850fa9', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer #019ecca5-38c5-7101-840b-5aa6d834a383 is -1.0000336264468 days overdue.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"\\u26a0\\ufe0f Transfer Delayed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
('3afec30d-1379-4795-84d6-964317ab6c79', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 2 x Desktop Computer has been completed.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"Inventory Transfer Completed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:53', '2026-06-15 01:16:53'),
('3c14f88c-f9b3-4d6a-9009-9426d5b9fe8b', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019f3c05-4e86-71e3-82ef-f91a21a69973","view":"filament::components.button.index"}],"body":"RECEIVE: 1 x Rack Server at Repair Depot.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('3e3991c0-6600-4685-9549-ff02e0710386', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 1 x Rack Server has been approved.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"Inventory Transfer Approved","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-16 14:46:44', '2026-06-16 14:46:44'),
('3f1b6d26-6715-4ef7-b5dd-b18496180763', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 1 x Rack Server from Data Center Spares to Repair Depot is -2.0000395588889 days overdue.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"\\u26a0\\ufe0f Transfer Delayed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
('4488ffa8-acb6-45c0-89be-c6e0f1fc90b0', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec7e3-231d-73d3-994d-c65bdc698dde","view":"filament::components.button.index"}],"body":"RECEIVE: 2 x Desktop Computer at Data Center Spares.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('4c79bbf9-4499-4f92-b2be-3a3e21f72447', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Database Server 1 - Current value: 17859.742624224","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-01 19:41:16', '2026-06-01 19:41:16'),
('50fee5a4-3d0f-42f3-a0d4-084a13f27273', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 7550.260863951","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 17:38:23', '2026-05-19 17:38:23'),
('5897033b-5e9f-4bcd-94eb-50906607b26a', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('5b819d6c-1ee3-43e6-a1fe-d3981c59bfee', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 2 x Desktop Computer has been approved.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"Inventory Transfer Approved","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 00:42:06', '2026-06-15 00:42:06'),
('622cd429-3c47-4fd5-a471-01f78f7895de', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-18 00:00:03', '2026-06-18 00:00:03'),
('6597286c-a183-4c31-84b4-528d59ee5fb6', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Graphic Designer Workstation Laptop - Current value: 45196.933615599","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('67c741f4-8daf-4d5d-9d59-d7f7c4d04909', 'App\\Notifications\\AssetAssignedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"title":"Asset Assigned","body":"Asset ''Perimeter Firewall'' has been assigned to Network Operations.","asset_id":"019e1d6b-6752-7108-b423-7377f09ee8b1","assignment_id":"019e2537-5552-71ea-ad0a-6013b201a5cb","url":"\\/admin\\/assets\\/019e1d6b-6752-7108-b423-7377f09ee8b1\\/edit"}', NULL, '2026-05-14 06:40:43', '2026-05-14 06:40:43'),
('6d259317-ae23-4a1b-988e-6369a295be13', 'App\\Notifications\\AssetAssignedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View Asset","shouldClose":false,"shouldMarkAsRead":true,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"\\/admin\\/assets\\/019e1d6b-674e-736f-bdaf-9031663cfa6a\\/edit","view":"filament::components.link"}],"body":"Asset ''IT Workstation'' has been assigned to Unknown.","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', '2026-05-14 16:19:11', '2026-05-14 16:17:00', '2026-05-14 16:19:11'),
('7b4c0803-c29f-4682-bacd-438692d382f4', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019f3c05-4e51-71df-8930-e729428f5172","view":"filament::components.button.index"}],"body":"ISSUE: 1 x Rack Server at Data Center Spares.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('82ea3e1d-081d-44c4-a258-0c3baf00768e', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec240-117e-7045-8057-d81213dfd5a8","view":"filament::components.button.index"}],"body":"RECEIVE: 7 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-13 23:00:39', '2026-06-13 23:00:39'),
('883c7f28-74cf-4142-b5e1-8fbeda3d9e54', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec7e3-231d-73d3-994d-c65bdc698dde","view":"filament::components.button.index"}],"body":"RECEIVE: 2 x Desktop Computer at Data Center Spares.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('949c4baa-10ed-42f7-804c-b91ea565ec03', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019f3c05-4e86-71e3-82ef-f91a21a69973","view":"filament::components.button.index"}],"body":"RECEIVE: 1 x Rack Server at Repair Depot.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('95b405c2-e1e0-4c2a-a85b-ef0a80a65be8', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Finance Manager PR-5560 - Current value: 35000.00","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('978b2ec0-2744-42d8-82fb-baa5826f2d7f', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 5065.2041303178","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 16:34:13', '2026-05-19 16:34:13'),
('97983e87-3f96-4262-bb2c-e022100fd335', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/ims.test\\/admin\\/inventory\\/inventory-transactions\\/019e2c7c-eceb-7079-a576-323176fa07b4","view":"filament::components.button.index"}],"body":"receive: 1 x Rack Server at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-15 16:34:05', '2026-05-15 16:34:05'),
('9cb0a6ee-114e-4b40-abd6-f49d403a86f0', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Graphic Designer Workstation Laptop - Current value: 45196.758628887","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('a2f1e84d-7bae-4d27-8898-b80e914be103', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 1 x Rack Server from Data Center Spares to Repair Depot is -1.0000336264468 days overdue.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"\\u26a0\\ufe0f Transfer Delayed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02'),
('a52bb916-459d-42dd-a563-af8f00ac1afd', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ebb89-ccfe-70ac-9492-f2a3d80d395f","view":"filament::components.button.index"}],"body":"ISSUE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
('ac7ee5d8-650e-49a8-9677-a35ea298d64b', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Finance Manager PR-5560 - Current value: 35032.602824855","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:57', '2026-06-14 17:55:57'),
('adf2f6a7-b0cf-4cb8-85f5-129ca155513f', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019f3c05-4e51-71df-8930-e729428f5172","view":"filament::components.button.index"}],"body":"ISSUE: 1 x Rack Server at Data Center Spares.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:08', '2026-07-07 14:30:08'),
('afee256e-ac6e-4bbe-b665-958daec70e1b', 'App\\Notifications\\AssetAssignedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"title":"Asset Assigned","body":"Asset ''Perimeter Firewall'' has been assigned to Global Headquarters.","asset_id":"019e1d6b-6752-7108-b423-7377f09ee8b1","assignment_id":"019e2620-a35d-70d8-9b17-1f244e091895","url":"\\/admin\\/assets\\/019e1d6b-6752-7108-b423-7377f09ee8b1\\/edit"}', NULL, '2026-05-14 10:55:33', '2026-05-14 10:55:33'),
('aff7f31e-60ff-40cc-88d9-1adb3d14648a', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/ims.test\\/admin\\/inventory\\/inventory-transactions\\/019e2c7c-eceb-7079-a576-323176fa07b4","view":"filament::components.button.index"}],"body":"receive: 1 x Rack Server at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-15 16:34:05', '2026-05-15 16:34:05'),
('b60baa0e-4c83-4a2b-818f-faf2384f98c9', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"App Server 1 - Current value: 16139.029230226","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-10 22:44:50', '2026-06-10 22:44:50'),
('b6da60dc-97f7-4d6c-9739-11ebe568ad9f', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ebb89-ccfe-70ac-9492-f2a3d80d395f","view":"filament::components.button.index"}],"body":"ISSUE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-12 15:43:50', '2026-06-12 15:43:50'),
('b8a93a65-a870-4b31-96c9-ffb6ed64aaff', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 155244.32930951","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 18:13:13', '2026-05-19 18:13:13'),
('c240cba3-ca19-4e25-9c69-b7c3e7b38f7c', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Finance Manager PR-5560 - Current value: 35059.778167767","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-14 17:55:58', '2026-06-14 17:55:58'),
('c768c84d-0196-4b08-a0e4-dcecd3e9c6a4', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Transfer of 1 x Rack Server has been completed.","color":null,"duration":"persistent","icon":null,"iconColor":null,"status":null,"title":"Inventory Transfer Completed","view":null,"viewData":[],"format":"filament"}', NULL, '2026-07-07 14:30:10', '2026-07-07 14:30:10'),
('c86679d1-3100-410a-8a82-c364e0151473', 'App\\Notifications\\AssetAssignedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Asset ''Perimeter Firewall'' has been assigned to Unknown.","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-14 16:24:54', '2026-05-14 16:24:54'),
('ccfa0d0b-d170-4250-a36b-0bfc4b2f78f8', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: 16007.142456943","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 16:29:06', '2026-05-19 16:29:06'),
('d4a705e6-e788-49ea-8a70-119ddf673bc5', 'App\\Notifications\\StockAdjustedNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[{"name":"view","alpineClickHandler":null,"color":null,"event":null,"eventData":[],"dispatchDirection":false,"dispatchToComponent":null,"extraAttributes":[],"icon":null,"iconPosition":"before","iconSize":null,"isOutlined":false,"isDisabled":false,"label":"View","shouldClose":false,"shouldMarkAsRead":false,"shouldMarkAsUnread":false,"shouldOpenUrlInNewTab":false,"shouldPostToUrl":false,"size":"sm","tooltip":null,"url":"http:\\/\\/127.0.0.1:8000\\/admin\\/inventory\\/inventory-transactions\\/019ec7e3-2302-72e2-9df2-df8d09532279","view":"filament::components.button.index"}],"body":"ISSUE: 2 x Desktop Computer at Main Warehouse.","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Stock Adjusted","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-15 01:16:52', '2026-06-15 01:16:52'),
('d8285bf5-aa35-495c-a8b1-7ef2135d342a', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Graphic Designer Workstation Laptop - Current value: 0","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-01 19:41:16', '2026-06-01 19:41:16'),
('de169755-862e-4039-8367-c1613262d212', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"IT Workstation - Current value: 5102.6760293029","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-28 09:26:13', '2026-05-28 09:26:13'),
('e1785733-9156-4c28-acc2-0767851021eb', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Current value: ","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-05-19 16:29:06', '2026-05-19 16:29:06'),
('e32be73f-36a7-40c2-80bf-72df63f4260a', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Core Switch - Current value: 7610.8605849883","color":null,"duration":"persistent","icon":"heroicon-o-check-circle","iconColor":"success","status":"success","title":"Depreciation updated","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-10 22:44:50', '2026-06-10 22:44:50'),
('e67434a3-3d9e-405b-95f9-4bd83a477701', 'App\\Notifications\\LowStockNotification', 'App\\Models\\User', '019e1d6b-66ac-71d4-852f-c20f798be9d9', '{"actions":[],"body":"Low Stock Alert: Desktop Computer","color":null,"duration":"persistent","icon":"heroicon-o-computer-desktop","iconColor":"success","status":"success","title":"Asset Assigned","view":null,"viewData":[],"format":"filament"}', NULL, '2026-06-17 00:00:02', '2026-06-17 00:00:02');

INSERT INTO `procurement_items` (`id`, `procurement_order_id`, `asset_type_id`, `quantity_ordered`, `quantity_received`, `unit_cost`, `total_cost`, `specifications`, `requested_for_department_id`, `requested_for_location_id`, `notes`, `status`, `created_at`, `updated_at`) VALUES ('019e1d6b-6793-704e-b458-91a89ee57c4b', '019e1d6b-6790-72d2-a9a0-eb8c3bb2dfdb', '019e1d6b-66da-7143-b336-13cc5512c39d', 3, 3, 12000.00, 36000.00, '[]', NULL, NULL, NULL, 'received', '2026-05-12 18:20:38', '2026-05-15 16:34:05');

INSERT INTO `procurement_orders` (`id`, `vendor_id`, `default_warehouse_id`, `requested_by`, `approved_by`, `order_number`, `type`, `status`, `order_date`, `expected_delivery_date`, `actual_delivery_date`, `subtotal`, `tax_amount`, `shipping_cost`, `total_cost`, `currency`, `payment_terms`, `shipping_info`, `notes`, `approval_history`, `created_at`, `updated_at`, `deleted_at`) VALUES ('019e1d6b-6790-72d2-a9a0-eb8c3bb2dfdb', '019e1d6b-61fe-70a8-b866-c2392312bbe5', '019e1d6b-6708-7131-b606-7b77828fbbc1', '019e1d6b-66cf-730b-aa50-c9db98d3dec6', NULL, 'PO-2024-001', 'purchase', 'received', '2024-05-01', '2024-05-15', '2026-05-15', 36000.00, 2880.00, 500.00, 39380.00, 'USD', '[]', '[]', NULL, '[]', '2026-05-12 18:20:38', '2026-05-15 16:34:05', NULL);

INSERT INTO `sla_definitions` (`id`, `name`, `applicable_to`, `criticality`, `response_time_minutes`, `resolution_time_minutes`, `uptime_percentage_target`, `escalation_rules`, `notification_rules`, `penalty_terms`, `is_active`, `created_at`, `updated_at`) VALUES 
('019e1d6b-66f2-71c8-b7f0-00dad9c3b9c9', 'Critical Incident SLA', 'work_order', 'critical', 15, 60, NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-66f7-7306-9d74-a10228df8e3a', 'High Priority SLA', 'work_order', 'high', 30, 240, NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-66f9-7384-971c-726698391deb', 'Medium Priority SLA', 'work_order', 'medium', 60, 480, NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-66fc-7357-bdd5-6ca9a840b8cd', 'Low Priority SLA', 'work_order', 'low', 120, 1440, NULL, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-66fe-701f-86d2-b3b7c71f8db9', 'Critical Asset SLA', 'asset', 'critical', 10, 30, 99, NULL, NULL, NULL, 1, '2026-05-12 18:20:38', '2026-05-12 18:20:38');

INSERT INTO `software_licenses` (`id`, `vendor_id`, `name`, `license_key`, `software_name`, `version`, `type`, `renewal_type`, `auto_renew`, `support_level`, `termination_notice_days`, `total_seats`, `used_seats`, `purchase_date`, `start_date`, `expiry_date`, `cost_per_seat`, `total_cost`, `status`, `metadata`, `created_at`, `updated_at`, `deleted_at`) VALUES ('019e3c77-e9ee-70d6-af74-c0e2235409c7', '019e1d6b-6208-71f2-b5d8-09ab70ccd432', 'Visio Professional', 'KNH8D-FGTV4-4GHWD-RMHQJ-TRPC6', 'Microsoft Visio', '2025', 'enterprise', NULL, 0, NULL, NULL, 5, 1, '2026-05-18', '2026-05-31', '2027-05-31', 1750.00, 8750.00, 'active', '[]', '2026-05-18 19:02:32', '2026-05-21 10:54:17', NULL);

INSERT INTO `tags` (`id`, `name`, `slug`, `type`, `color`, `description`, `created_at`, `updated_at`) VALUES 
('019e1d6b-6719-705d-b23b-d04d6697bb83', 'Production', 'production', NULL, '#10b981', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-671c-73f1-b621-a65b13650d5c', 'Development', 'development', NULL, '#6366f1', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-671e-72aa-8a55-34cb4e8429ab', 'Critical', 'critical', NULL, '#ef4444', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-6721-7199-a35f-81b9f7bfe279', 'Legacy', 'legacy', NULL, '#f59e0b', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-6723-71ab-981e-6473e7a2ecaf', 'Cloud', 'cloud', NULL, '#3b82f6', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019e1d6b-6725-729f-9c4d-84cd2c7734b6', 'On-Premise', 'on-premise', NULL, '#8b5cf6', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38'),
('019ebb6a-c112-70be-aa16-31e0b47f965c', 'Test Tag', 'test-tag', 'Tyype', '#e83535', NULL, '2026-06-12 15:09:56', '2026-06-12 15:09:56');

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `type`, `timezone`, `preferences`, `default_location_id`, `deleted_at`) VALUES 
('019e1d6b-66ac-71d4-852f-c20f798be9d9', 'Admin User', 'admin@ims.com', '2026-06-03 22:38:37', '$2y$12$R02xfuESVC/yibRnWqcp1e6RGDvPdr2vif9yMHIdlxruWVqM2EjDi', NULL, '2026-05-12 18:20:38', '2026-06-03 22:38:37', 'admin', 'UTC', NULL, '019e1d6b-61d0-73b6-9d54-29fd39668ab6', NULL),
('019e1d6b-66cb-735f-9274-66277289d546', 'IT Manager', 'it.manager@example.com', NULL, '$2y$12$mPcZ5GQRVhrYUpRhNkA8NuAU9DXvJVWl4526VvH838zb9Jand6A7a', NULL, '2026-05-12 18:20:38', '2026-05-14 06:10:47', 'manager', 'UTC', NULL, '019e1d6b-61d0-73b6-9d54-29fd39668ab6', NULL),
('019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', 'Network Engineer', 'net.eng@example.com', NULL, '$2y$12$CG.u6WvW6ay2dZF3fTp8v.4jTO.9.yschJor8Q15iXFLH8Mt3D4tO', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38', 'technician', 'UTC', NULL, NULL, NULL),
('019e1d6b-66cf-730b-aa50-c9db98d3dec6', 'Procurement Officer', 'procurement@example.com', NULL, '$2y$12$Piu3/Nwy7ja.bEessJuUMuRccE82pckP0rz3PNs4QWJIid0Sr0Vyu', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38', 'manager', 'UTC', NULL, NULL, NULL),
('019e1d6b-66d2-7119-a6bd-24bf028aed4c', 'Facilities Manager', 'facilities@example.com', NULL, '$2y$12$AJkX/f0s7vYxqJlfkTUByOD6NvCvQXhXtTtYiW.5/R.Iahpzz1nyG', NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38', 'manager', 'UTC', NULL, NULL, NULL);

INSERT INTO `vendors` (`id`, `name`, `code`, `tax_id`, `vendor_tier`, `address`, `contact_info`, `contract_details`, `contract_start_date`, `contract_end_date`, `contract_value`, `performance_rating`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-61fe-70a8-b866-c2392312bbe5', 'Dell Technologies', 'DELL', NULL, 'strategic', '[]', '{"email": "support@dell.com", "phone": "+198765432123"}', '[]', NULL, NULL, NULL, 95, 1, '2026-05-12 18:20:37', '2026-05-15 05:18:11', NULL),
('019e1d6b-6204-73ce-af28-77ed0b7e4a9c', 'Cisco Systems', 'CISCO', NULL, 'strategic', NULL, NULL, NULL, NULL, NULL, NULL, 98, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-6208-71f2-b5d8-09ab70ccd432', 'Microsoft', 'MSFT', NULL, 'strategic', NULL, NULL, NULL, NULL, NULL, NULL, 97, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-620a-71e6-9f27-e1543cb12512', 'HP Inc.', 'HP', NULL, 'preferred', NULL, NULL, NULL, NULL, NULL, NULL, 88, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-620c-7341-a2f3-06dd9e411631', 'Lenovo', 'LENOVO', NULL, 'standard', NULL, NULL, NULL, NULL, NULL, NULL, 82, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-620f-7210-9b3b-283975158533', 'Schneider Electric', 'SCHNEIDER', NULL, 'preferred', NULL, NULL, NULL, NULL, NULL, NULL, 91, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL),
('019e1d6b-6211-7315-b109-cb3a3252813a', 'Vertiv', 'VERTIV', NULL, 'standard', NULL, NULL, NULL, NULL, NULL, NULL, 85, 1, '2026-05-12 18:20:37', '2026-05-12 18:20:37', NULL);

INSERT INTO `warranties` (`id`, `asset_id`, `vendor_id`, `warranty_number`, `type`, `coverage_level`, `start_date`, `end_date`, `duration_months`, `cost`, `terms`, `covered_components`, `exclusions`, `support_contact`, `support_phone`, `support_email`, `status`, `claim_history`, `auto_renew`, `created_at`, `updated_at`) VALUES 
('019e6a0d-9376-71c8-b439-a5bf08fcecc1', '019e1d6b-6743-7170-9335-a3fa2d491e13', '019e1d6b-61fe-70a8-b866-c2392312bbe5', 'WAR-2026-0001', 'manufacturer', 'full', '2025-05-27', '2027-05-27', 24, NULL, '[]', '[{"component": "Hard Disk (SSD NVMe)"}]', '[]', NULL, NULL, NULL, 'active', '[{"date": null, "status": null, "description": null}, {"date": "2026-05-29", "status": "approved", "description": "Done"}]', 0, '2026-05-27 19:58:55', '2026-06-21 23:31:59'),
('019ec1b8-ffd1-7212-8f1c-aa16b4c63394', '019e3c51-30f4-70f4-a45d-3637111a6c30', '019e1d6b-61fe-70a8-b866-c2392312bbe5', 'WAR-2026-0002', 'manufacturer', 'partial', '2025-10-01', '2026-10-01', 12, NULL, '[]', '[]', '[]', NULL, NULL, NULL, 'active', '[{"date": null, "status": null, "description": null}]', 0, '2026-06-13 20:33:07', '2026-06-13 20:33:07');

INSERT INTO `work_order_tasks` (`id`, `work_order_id`, `title`, `description`, `status`, `assigned_to`, `sort_order`, `started_at`, `completed_at`, `estimated_minutes`, `actual_minutes`, `checklist`, `task_data`, `created_at`, `updated_at`) VALUES ('019e1f84-cdf7-72d0-b17e-16950c725da8', '019e1d6b-675b-73b3-9ae7-baec24650e84', 'Testing this working Task', NULL, 'pending', '019e1d6b-66ac-71d4-852f-c20f798be9d9', 0, '2026-05-13 08:37:10', NULL, 180, NULL, NULL, NULL, '2026-05-13 04:07:37', '2026-05-13 04:07:37');

INSERT INTO `work_orders` (`id`, `work_order_number`, `title`, `description`, `type`, `status`, `priority`, `impact`, `urgency`, `asset_id`, `location_id`, `requested_by`, `assigned_to`, `approved_by`, `department_id`, `submitted_at`, `approved_at`, `started_at`, `completed_at`, `closed_at`, `due_at`, `sla_response_by`, `sla_resolve_by`, `estimated_cost`, `actual_cost`, `affected_services`, `change_plan`, `rollback_plan`, `testing_plan`, `implementation_notes`, `approval_chain`, `custom_fields`, `parent_work_order_id`, `is_recurring`, `recurrence_pattern`, `created_at`, `updated_at`, `deleted_at`) VALUES 
('019e1d6b-675b-73b3-9ae7-baec24650e84', 'WO-001', 'Replace failed disk in Database Server', '<p>Disk in slot 3 showing predictive failure.</p>', 'maintenance', 'in_progress', 'p2', 'medium', 'medium', '019e1d6b-6736-73fa-a907-f28b79c33491', '019e1d6b-61d4-7328-a77b-377a559d3094', '019e1d6b-66cb-735f-9274-66277289d546', '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', NULL, NULL, '2026-05-11 18:20:38', NULL, '2026-05-12 18:20:38', NULL, NULL, '2026-05-14 18:20:38', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-05-12 18:20:38', '2026-05-13 04:07:37', NULL),
('019e1d6b-6763-735e-9e90-d0d5ef7896c8', 'WO-002', 'Rack cooling malfunction', 'Temperature in Rack A12 above threshold.', 'incident', 'submitted', 'p1', 'medium', 'medium', NULL, '019e1d6b-61d4-7328-a77b-377a559d3094', NULL, '019e1d6b-66cd-70f3-aeb0-0f7d10ca424d', NULL, NULL, '2026-05-12 18:20:38', NULL, NULL, NULL, NULL, '2026-05-13 00:20:38', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-05-12 18:20:38', '2026-05-12 18:20:38', NULL);


-- Restore original session settings
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
SET SQL_MODE=@OLD_SQL_MODE;
SET SQL_NOTES=@OLD_SQL_NOTES;
