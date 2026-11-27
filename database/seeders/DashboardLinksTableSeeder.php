<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class DashboardLinksTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('dashboard_links')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Agregar permisos',
    'route' => 'agregar-permisos',
    'order' => 1,
    'submenu_id' => 1,
    'permission_id' => 24,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Lista de permisos',
    'route' => 'permisos',
    'order' => 2,
    'submenu_id' => 1,
    'permission_id' => 23,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Agregar roles',
    'route' => 'agregar-roles',
    'order' => 1,
    'submenu_id' => 2,
    'permission_id' => 28,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Lista de roles',
    'route' => 'roles',
    'order' => 2,
    'submenu_id' => 2,
    'permission_id' => 27,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Lista de usuarios',
    'route' => 'usuarios',
    'order' => 2,
    'submenu_id' => 3,
    'permission_id' => 31,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  5 => 
  array (
    'id' => 8,
    'name' => 'Agregar productos para venta',
    'route' => 'agregar-productos',
    'order' => 1,
    'submenu_id' => 5,
    'permission_id' => 4,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  6 => 
  array (
    'id' => 9,
    'name' => 'Lista de productos para venta',
    'route' => 'productos',
    'order' => 2,
    'submenu_id' => 5,
    'permission_id' => 3,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  7 => 
  array (
    'id' => 12,
    'name' => 'Agregar venta',
    'route' => 'agregar-venta',
    'order' => 1,
    'submenu_id' => 7,
    'permission_id' => 16,
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  8 => 
  array (
    'id' => 13,
    'name' => 'Lista de ventas',
    'route' => 'ventas',
    'order' => 2,
    'submenu_id' => 7,
    'permission_id' => 15,
    'created_at' => '2025-01-26 04:15:07',
    'updated_at' => '2025-01-26 04:15:07',
  ),
  9 => 
  array (
    'id' => 14,
    'name' => 'Agregar tipo de pago',
    'route' => 'agregar-tipo-pago',
    'order' => 1,
    'submenu_id' => 8,
    'permission_id' => 20,
    'created_at' => '2025-01-26 04:15:07',
    'updated_at' => '2025-01-26 04:15:07',
  ),
  10 => 
  array (
    'id' => 15,
    'name' => 'Lista de tipos de pago',
    'route' => 'tipos-pagos',
    'order' => 2,
    'submenu_id' => 8,
    'permission_id' => 19,
    'created_at' => '2025-01-26 04:15:07',
    'updated_at' => '2025-01-26 04:15:07',
  ),
  11 => 
  array (
    'id' => 24,
    'name' => 'Agregar cliente',
    'route' => 'agregar-cliente',
    'order' => 1,
    'submenu_id' => 13,
    'permission_id' => 34,
    'created_at' => '2026-05-23 13:21:57',
    'updated_at' => '2026-05-23 13:22:00',
  ),
  12 => 
  array (
    'id' => 25,
    'name' => 'Lista de clientes',
    'route' => 'clientes',
    'order' => 2,
    'submenu_id' => 13,
    'permission_id' => 35,
    'created_at' => '2026-05-23 13:21:58',
    'updated_at' => '2026-05-23 13:22:02',
  ),
  13 => 
  array (
    'id' => 26,
    'name' => 'Agregar usuario',
    'route' => 'agregar-usuario',
    'order' => 1,
    'submenu_id' => 3,
    'permission_id' => 31,
    'created_at' => '2026-05-23 13:21:59',
    'updated_at' => '2026-05-23 13:22:01',
  ),
  14 => 
  array (
    'id' => 32,
    'name' => 'Gestionar un inventario',
    'route' => 'agregar-inventario-clientes',
    'order' => 1,
    'submenu_id' => 19,
    'permission_id' => 12,
    'created_at' => '2026-05-23 13:21:52',
    'updated_at' => '2026-05-23 13:21:54',
  ),
  15 => 
  array (
    'id' => 33,
    'name' => 'Lista de inventario',
    'route' => 'inventario-clientes',
    'order' => 2,
    'submenu_id' => 19,
    'permission_id' => 12,
    'created_at' => '2026-05-23 13:23:00',
    'updated_at' => '2026-05-23 13:23:01',
  ),
  16 => 
  array (
    'id' => 34,
    'name' => 'Lista de materia prima',
    'route' => 'materia-prima',
    'order' => 2,
    'submenu_id' => 20,
    'permission_id' => 39,
    'created_at' => '2026-05-25 19:58:03',
    'updated_at' => '2026-05-25 19:58:04',
  ),
  17 => 
  array (
    'id' => 35,
    'name' => 'Agregar materia prima',
    'route' => 'agregar-materia-prima',
    'order' => 1,
    'submenu_id' => 20,
    'permission_id' => 38,
    'created_at' => '2026-05-25 19:58:36',
    'updated_at' => '2026-05-25 19:58:18',
  ),
  18 => 
  array (
    'id' => 36,
    'name' => 'Lista de almacenes',
    'route' => 'almacenes',
    'order' => 2,
    'submenu_id' => 21,
    'permission_id' => 40,
    'created_at' => '2026-05-26 00:30:33',
    'updated_at' => '2026-05-26 00:30:39',
  ),
  19 => 
  array (
    'id' => 37,
    'name' => 'Agregar almacén',
    'route' => 'agregar-almacenes',
    'order' => 1,
    'submenu_id' => 21,
    'permission_id' => 44,
    'created_at' => '2026-05-26 00:30:23',
    'updated_at' => '2026-05-26 00:30:40',
  ),
  20 => 
  array (
    'id' => 38,
    'name' => 'Agregar lote',
    'route' => 'agregar-lotes',
    'order' => 1,
    'submenu_id' => 22,
    'permission_id' => 41,
    'created_at' => '2026-05-26 04:07:00',
    'updated_at' => '2026-05-26 04:07:04',
  ),
  21 => 
  array (
    'id' => 39,
    'name' => 'Lista de lotes',
    'route' => 'lotes',
    'order' => 1,
    'submenu_id' => 22,
    'permission_id' => 49,
    'created_at' => '2026-05-26 04:07:37',
    'updated_at' => '2026-05-26 04:07:38',
  ),
  22 => 
  array (
    'id' => 40,
    'name' => 'Agregar receta',
    'route' => 'agregar-recetas',
    'order' => 1,
    'submenu_id' => 23,
    'permission_id' => 45,
    'created_at' => '2026-05-26 15:54:06',
    'updated_at' => '2026-05-26 15:54:07',
  ),
  23 => 
  array (
    'id' => 41,
    'name' => 'Lista de recetas',
    'route' => 'recetas',
    'order' => 1,
    'submenu_id' => 23,
    'permission_id' => 46,
    'created_at' => '2026-05-26 15:54:37',
    'updated_at' => '2026-05-26 15:54:38',
  ),
  24 => 
  array (
    'id' => 42,
    'name' => 'Agregar orden de producción',
    'route' => 'agregar-produccion',
    'order' => 1,
    'submenu_id' => 24,
    'permission_id' => 47,
    'created_at' => '2026-06-01 15:25:28',
    'updated_at' => '2026-06-01 15:25:29',
  ),
  25 => 
  array (
    'id' => 43,
    'name' => 'Lista de órdenes de producción',
    'route' => 'produccion',
    'order' => 2,
    'submenu_id' => 24,
    'permission_id' => 48,
    'created_at' => '2026-06-01 15:27:15',
    'updated_at' => '2026-06-01 15:27:15',
  ),
  26 => 
  array (
    'id' => 44,
    'name' => 'Ver lotes de producto terminado',
    'route' => 'lotes-producto',
    'order' => 1,
    'submenu_id' => 25,
    'permission_id' => 51,
    'created_at' => '2026-06-02 23:49:12',
    'updated_at' => '2026-06-02 23:49:14',
  ),
  27 => 
  array (
    'id' => 45,
    'name' => 'Agregar proveedor',
    'route' => 'agregar-proveedores',
    'order' => 1,
    'submenu_id' => 26,
    'permission_id' => 8,
    'created_at' => '2026-06-16 13:55:31',
    'updated_at' => '2026-06-16 13:55:32',
  ),
  28 => 
  array (
    'id' => 46,
    'name' => 'Lista de proveedores',
    'route' => 'proveedores',
    'order' => 1,
    'submenu_id' => 26,
    'permission_id' => 8,
    'created_at' => '2026-06-16 13:56:06',
    'updated_at' => '2026-06-16 13:56:08',
  ),
  29 => 
  array (
    'id' => 47,
    'name' => 'Agregar compras',
    'route' => 'agregar-compras',
    'order' => 1,
    'submenu_id' => 27,
    'permission_id' => 54,
    'created_at' => '2026-06-16 15:06:37',
    'updated_at' => '2026-06-16 15:06:38',
  ),
  30 => 
  array (
    'id' => 48,
    'name' => 'Lista de compras',
    'route' => 'compras',
    'order' => 1,
    'submenu_id' => 27,
    'permission_id' => 55,
    'created_at' => '2026-06-16 15:07:11',
    'updated_at' => '2026-06-16 15:07:12',
  ),
  31 => 
  array (
    'id' => 49,
    'name' => 'Agregar catalogo',
    'route' => 'agregar-catalogo',
    'order' => 1,
    'submenu_id' => 28,
    'permission_id' => 4,
    'created_at' => '2026-06-18 16:03:13',
    'updated_at' => '2026-06-18 16:03:13',
  ),
  32 => 
  array (
    'id' => 50,
    'name' => 'Lista de catalogo',
    'route' => 'catalogo',
    'order' => 1,
    'submenu_id' => 28,
    'permission_id' => 3,
    'created_at' => '2026-06-18 16:05:20',
    'updated_at' => '2026-06-18 16:05:20',
  ),
  33 => 
  array (
    'id' => 51,
    'name' => 'Lista de caducidad',
    'route' => 'caducidades',
    'order' => 1,
    'submenu_id' => 29,
    'permission_id' => 48,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  34 => 
  array (
    'id' => 52,
    'name' => 'Listado de cuentas',
    'route' => 'cuentas-pendientes',
    'order' => 1,
    'submenu_id' => 31,
    'permission_id' => 61,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  35 => 
  array (
    'id' => 53,
    'name' => 'Todos los reportes',
    'route' => 'reportes',
    'order' => 1,
    'submenu_id' => 32,
    'permission_id' => 33,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  36 => 
  array (
    'id' => 54,
    'name' => 'Ver un inventario de almácen',
    'route' => 'agregar-inventario-almacen',
    'order' => 1,
    'submenu_id' => 33,
    'permission_id' => 40,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  37 => 
  array (
    'id' => 55,
    'name' => 'Agregar inventario inicial',
    'route' => 'inventario-inicial',
    'order' => 1,
    'submenu_id' => 35,
    'permission_id' => 28,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  38 => 
  array (
    'id' => 56,
    'name' => 'Lista de inventario general por almacén',
    'route' => 'inventario-general',
    'order' => 1,
    'submenu_id' => 34,
    'permission_id' => 28,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  39 => 
  array (
    'id' => 57,
    'name' => 'Inventario general por clientes',
    'route' => 'inventario-general-clientes',
    'order' => 1,
    'submenu_id' => 34,
    'permission_id' => 28,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  40 => 
  array (
    'id' => 58,
    'name' => 'Agregar inventario a proveedores',
    'route' => 'agregar-inventario-vendedores',
    'order' => 1,
    'submenu_id' => 36,
    'permission_id' => 28,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  41 => 
  array (
    'id' => 59,
    'name' => 'Lista de inventario de vendedores',
    'route' => 'inventario-vendedores',
    'order' => 2,
    'submenu_id' => 36,
    'permission_id' => 27,
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
), 200) as $chunk) {
            DB::table('dashboard_links')->insert($chunk);
        }
    }
}
