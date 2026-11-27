-- =====================================================================
-- Actualización de producción (rama mejoras-seguridad-inventario)
--
-- Para servidores donde no se puede correr `php artisan migrate`.
-- Equivale a: php artisan simonel:baseline && php artisan migrate
--
-- * Se puede correr más de una vez: no duplica nada.
-- * No borra ni modifica datos existentes.
-- * Compatible con MySQL 5.7 y 8.
-- * RESPALDA LA BASE ANTES DE CORRERLO.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. Tabla de control de migraciones (si no existe)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Lectura de notificaciones por usuario
--    (migración 2026_11_27_000001_create_notification_user_table)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notification_user` (
  `notification_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`,`user_id`),
  KEY `notification_user_user_id_foreign` (`user_id`),
  CONSTRAINT `notification_user_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Permiso "Eliminar compras" para los roles que hoy agregan compras
--    (migración 2026_11_27_000002_add_delete_purchase_permission)
-- ---------------------------------------------------------------------
INSERT INTO `permissions` (`name`, `key_name`, `created_at`, `updated_at`)
SELECT 'Eliminar compras', 'delete.purchase', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `permissions` WHERE `key_name` = 'delete.purchase');

INSERT INTO `permission_role` (`permission_id`, `role_id`)
SELECT nuevo.id, pr.role_id
FROM `permission_role` pr
JOIN `permissions` crear ON crear.id = pr.permission_id AND crear.key_name = 'create.purchase'
JOIN `permissions` nuevo ON nuevo.key_name = 'delete.purchase'
WHERE NOT EXISTS (
  SELECT 1 FROM `permission_role` x
  WHERE x.permission_id = nuevo.id AND x.role_id = pr.role_id
);

-- ---------------------------------------------------------------------
-- 4. Registrar migraciones como ejecutadas
--    (las 2026_11_26_* describen la estructura que ya existe)
-- ---------------------------------------------------------------------
DELETE FROM `migrations` WHERE `migration` = '0000_00_00_000000_esquema_base';

INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000001_create_account_receivable_payments_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000001_create_account_receivable_payments_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000002_create_account_receivables_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000002_create_account_receivables_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000003_create_customer_credit_authorizations_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000003_create_customer_credit_authorizations_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000004_create_customer_credit_settings_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000004_create_customer_credit_settings_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000005_create_customer_product_prices_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000005_create_customer_product_prices_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000006_create_customers_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000006_create_customers_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000007_create_cuts_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000007_create_cuts_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000008_create_dashboard_links_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000008_create_dashboard_links_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000009_create_dashboard_sections_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000009_create_dashboard_sections_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000010_create_dashboard_submenus_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000010_create_dashboard_submenus_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000011_create_failed_jobs_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000011_create_failed_jobs_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000012_create_inventories_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000012_create_inventories_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000013_create_inventory_movements_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000013_create_inventory_movements_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000014_create_manufactured_products_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000014_create_manufactured_products_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000015_create_measures_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000015_create_measures_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000016_create_notifications_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000016_create_notifications_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000017_create_password_resets_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000017_create_password_resets_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000018_create_payment_sale_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000018_create_payment_sale_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000019_create_payments_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000019_create_payments_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000020_create_permission_role_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000020_create_permission_role_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000021_create_permissions_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000021_create_permissions_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000022_create_product_lots_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000022_create_product_lots_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000023_create_product_recipe_items_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000023_create_product_recipe_items_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000024_create_product_recipes_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000024_create_product_recipes_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000025_create_production_order_items_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000025_create_production_order_items_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000026_create_production_order_products_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000026_create_production_order_products_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000027_create_production_order_yields_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000027_create_production_order_yields_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000028_create_production_orders_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000028_create_production_orders_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000029_create_products_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000029_create_products_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000030_create_purchase_boning_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000030_create_purchase_boning_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000031_create_purchase_items_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000031_create_purchase_items_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000032_create_purchases_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000032_create_purchases_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000033_create_raw_material_lots_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000033_create_raw_material_lots_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000034_create_raw_material_movements_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000034_create_raw_material_movements_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000035_create_raw_materials_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000035_create_raw_materials_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000036_create_roles_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000036_create_roles_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000037_create_sale_product_lots_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000037_create_sale_product_lots_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000038_create_sale_products_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000038_create_sale_products_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000039_create_sales_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000039_create_sales_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000040_create_seller_inventory_assignment_lots_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000040_create_seller_inventory_assignment_lots_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000041_create_seller_inventory_assignments_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000041_create_seller_inventory_assignments_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000042_create_seller_inventory_movements_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000042_create_seller_inventory_movements_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000043_create_suppliers_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000043_create_suppliers_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000044_create_types_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000044_create_types_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000045_create_users_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000045_create_users_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000046_create_warehouses_table', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000046_create_warehouses_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_26_000047_add_foreign_keys', 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_26_000047_add_foreign_keys');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_27_000001_create_notification_user_table', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_27_000001_create_notification_user_table');
INSERT INTO `migrations` (`migration`, `batch`) SELECT '2026_11_27_000002_add_delete_purchase_permission', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_27_000002_add_delete_purchase_permission');

-- ---------------------------------------------------------------------
-- 5. Después de correrlo, limpia la caché de permisos de la aplicación:
--    borra el contenido de storage/framework/cache/data en el servidor
--    (o corre `php artisan cache:clear` si tienes acceso).
-- ---------------------------------------------------------------------
