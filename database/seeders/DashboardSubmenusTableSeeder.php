<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class DashboardSubmenusTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('dashboard_submenus')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Permisos',
    'icon' => 'permissions.svg',
    'order' => 1,
    'section_id' => 1,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Roles',
    'icon' => 'roles.svg',
    'order' => 2,
    'section_id' => 1,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Usuarios',
    'icon' => 'users.svg',
    'order' => 3,
    'section_id' => 1,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Categorías',
    'icon' => 'categories.svg',
    'order' => 6,
    'section_id' => 2,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Productos para venta',
    'icon' => 'products.svg',
    'order' => 1,
    'section_id' => 3,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  5 => 
  array (
    'id' => 7,
    'name' => 'Venta',
    'icon' => 'sales.svg',
    'order' => 2,
    'section_id' => 3,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  6 => 
  array (
    'id' => 8,
    'name' => 'Tipo de pago',
    'icon' => 'payments.svg',
    'order' => 3,
    'section_id' => 3,
    'created_at' => '2025-01-26 04:15:07',
    'updated_at' => '2025-01-26 04:15:07',
  ),
  7 => 
  array (
    'id' => 10,
    'name' => 'Presentaciones',
    'icon' => 'cuts.svg',
    'order' => 6,
    'section_id' => 2,
    'created_at' => '2025-02-08 13:25:18',
    'updated_at' => '2025-02-08 13:25:23',
  ),
  8 => 
  array (
    'id' => 13,
    'name' => 'Clientes',
    'icon' => 'clients.svg',
    'order' => 1,
    'section_id' => 10,
    'created_at' => '2026-05-23 13:20:40',
    'updated_at' => '2026-05-23 13:20:41',
  ),
  9 => 
  array (
    'id' => 19,
    'name' => 'Inventario por tienda de autoservicio',
    'icon' => 'inventory.svg',
    'order' => 4,
    'section_id' => 5,
    'created_at' => '2026-05-23 13:20:39',
    'updated_at' => '2026-05-23 13:20:42',
  ),
  10 => 
  array (
    'id' => 20,
    'name' => 'Materia prima',
    'icon' => 'rawmaterial.svg',
    'order' => 2,
    'section_id' => 2,
    'created_at' => '2026-05-25 19:57:04',
    'updated_at' => '2026-05-25 19:57:02',
  ),
  11 => 
  array (
    'id' => 21,
    'name' => 'Almacenes',
    'icon' => 'warehouse.svg',
    'order' => 1,
    'section_id' => 2,
    'created_at' => '2026-05-26 00:29:22',
    'updated_at' => '2026-05-26 00:29:23',
  ),
  12 => 
  array (
    'id' => 22,
    'name' => 'Lotes materia prima',
    'icon' => 'lotes.svg',
    'order' => 6,
    'section_id' => 2,
    'created_at' => '2026-05-26 04:06:12',
    'updated_at' => '2026-05-26 04:06:13',
  ),
  13 => 
  array (
    'id' => 23,
    'name' => 'Recetas',
    'icon' => 'receipts.svg',
    'order' => 4,
    'section_id' => 2,
    'created_at' => '2026-05-26 15:53:29',
    'updated_at' => '2026-05-26 15:53:31',
  ),
  14 => 
  array (
    'id' => 24,
    'name' => 'Órdenes de producción',
    'icon' => 'sales.svg',
    'order' => 5,
    'section_id' => 2,
    'created_at' => '2026-06-02 23:47:31',
    'updated_at' => '2026-06-02 23:47:32',
  ),
  15 => 
  array (
    'id' => 25,
    'name' => 'Lote de producto terminado',
    'icon' => 'lotes.svg',
    'order' => 7,
    'section_id' => 2,
    'created_at' => '2026-06-02 23:47:29',
    'updated_at' => '2026-06-02 23:47:30',
  ),
  16 => 
  array (
    'id' => 26,
    'name' => 'Proveedores',
    'icon' => 'suppliers.svg',
    'order' => 1,
    'section_id' => 8,
    'created_at' => '2026-06-16 13:54:07',
    'updated_at' => '2026-06-16 13:54:08',
  ),
  17 => 
  array (
    'id' => 27,
    'name' => 'Compras',
    'icon' => 'sales.svg',
    'order' => 2,
    'section_id' => 9,
    'created_at' => '2026-06-16 13:54:29',
    'updated_at' => '2026-06-16 13:54:31',
  ),
  18 => 
  array (
    'id' => 28,
    'name' => 'Catálogo de productos',
    'icon' => 'products.svg',
    'order' => 3,
    'section_id' => 2,
    'created_at' => '2026-06-18 15:59:45',
    'updated_at' => '2026-06-18 15:59:47',
  ),
  19 => 
  array (
    'id' => 29,
    'name' => 'Caducidades',
    'icon' => 'products.svg',
    'order' => 8,
    'section_id' => 2,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  20 => 
  array (
    'id' => 31,
    'name' => 'Cuentas por cobrar',
    'icon' => 'sales.svg',
    'order' => 1,
    'section_id' => 11,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  21 => 
  array (
    'id' => 32,
    'name' => 'Reportes',
    'icon' => 'sales.svg',
    'order' => 1,
    'section_id' => 12,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  22 => 
  array (
    'id' => 33,
    'name' => 'Inventario por almacén',
    'icon' => 'inventory.svg',
    'order' => 3,
    'section_id' => 5,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  23 => 
  array (
    'id' => 34,
    'name' => 'Inventario general',
    'icon' => 'inventory.svg',
    'order' => 2,
    'section_id' => 5,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  24 => 
  array (
    'id' => 35,
    'name' => 'Inventario inicial',
    'icon' => 'inventory.svg',
    'order' => 1,
    'section_id' => 5,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  25 => 
  array (
    'id' => 36,
    'name' => 'Inventario de vendedores',
    'icon' => 'inventory.svg',
    'order' => 1,
    'section_id' => 5,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
), 200) as $chunk) {
            DB::table('dashboard_submenus')->insert($chunk);
        }
    }
}
