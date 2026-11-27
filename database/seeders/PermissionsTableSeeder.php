<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('permissions')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Cambiar contraseña',
    'key_name' => 'update.password',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Cambiar Perfil',
    'key_name' => 'update.profile',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Ver productos',
    'key_name' => 'view.products',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Agregar productos',
    'key_name' => 'create.products',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Editar productos',
    'key_name' => 'edit.products',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'Eliminar productos',
    'key_name' => 'delete.products',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  6 => 
  array (
    'id' => 7,
    'name' => 'Ver categorias',
    'key_name' => 'view.categories',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  7 => 
  array (
    'id' => 8,
    'name' => 'Agregar categorias',
    'key_name' => 'create.categories',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  8 => 
  array (
    'id' => 9,
    'name' => 'Editar categorias',
    'key_name' => 'edit.categories',
    'created_at' => '2025-01-26 04:15:03',
    'updated_at' => '2025-01-26 04:15:03',
  ),
  9 => 
  array (
    'id' => 10,
    'name' => 'Eliminar categorias',
    'key_name' => 'delete.categories',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  10 => 
  array (
    'id' => 11,
    'name' => 'Ver inventario',
    'key_name' => 'view.inventories',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  11 => 
  array (
    'id' => 12,
    'name' => 'Agregar inventario',
    'key_name' => 'create.inventories',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  12 => 
  array (
    'id' => 13,
    'name' => 'Editar inventario',
    'key_name' => 'edit.inventories',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  13 => 
  array (
    'id' => 14,
    'name' => 'Eliminar inventario',
    'key_name' => 'delete.inventories',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  14 => 
  array (
    'id' => 15,
    'name' => 'Ver ventas',
    'key_name' => 'view.quotations',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  15 => 
  array (
    'id' => 16,
    'name' => 'Agregar ventas',
    'key_name' => 'create.quotations',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  16 => 
  array (
    'id' => 17,
    'name' => 'Editar ventas',
    'key_name' => 'edit.quotations',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  17 => 
  array (
    'id' => 18,
    'name' => 'Eliminar venta',
    'key_name' => 'delete.quotations',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  18 => 
  array (
    'id' => 19,
    'name' => 'Ver tipos de pago',
    'key_name' => 'view.payments',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  19 => 
  array (
    'id' => 20,
    'name' => 'asignar tipo de pago',
    'key_name' => 'create.payments',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  20 => 
  array (
    'id' => 21,
    'name' => 'Editar tipos de pago',
    'key_name' => 'edit.payments',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  21 => 
  array (
    'id' => 22,
    'name' => 'Eliminar tipos de pago',
    'key_name' => 'delete.payments',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  22 => 
  array (
    'id' => 23,
    'name' => 'Ver permisos',
    'key_name' => 'view.permissions',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  23 => 
  array (
    'id' => 24,
    'name' => 'Agregar permisos',
    'key_name' => 'create.permissions',
    'created_at' => '2025-01-26 04:15:04',
    'updated_at' => '2025-01-26 04:15:04',
  ),
  24 => 
  array (
    'id' => 25,
    'name' => 'Editar permisos',
    'key_name' => 'edit.permissions',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  25 => 
  array (
    'id' => 26,
    'name' => 'Eliminar permisos',
    'key_name' => 'delete.permissions',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  26 => 
  array (
    'id' => 27,
    'name' => 'Ver roles',
    'key_name' => 'view.roles',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  27 => 
  array (
    'id' => 28,
    'name' => 'Agregar roles',
    'key_name' => 'create.roles',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  28 => 
  array (
    'id' => 29,
    'name' => 'Editar roles',
    'key_name' => 'edit.roles',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  29 => 
  array (
    'id' => 30,
    'name' => 'Eliminar roles',
    'key_name' => 'delete.roles',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  30 => 
  array (
    'id' => 31,
    'name' => 'Ver Usuarios',
    'key_name' => 'view.users',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  31 => 
  array (
    'id' => 32,
    'name' => 'Agregar usuarios',
    'key_name' => 'create.users',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  32 => 
  array (
    'id' => 33,
    'name' => 'Ver estadísticas',
    'key_name' => 'view.statistics',
    'created_at' => '2025-01-26 04:15:05',
    'updated_at' => '2025-01-26 04:15:05',
  ),
  33 => 
  array (
    'id' => 34,
    'name' => 'Agregar clientes',
    'key_name' => 'create.customers',
    'created_at' => '2025-02-20 08:30:40',
    'updated_at' => '2025-02-20 08:30:40',
  ),
  34 => 
  array (
    'id' => 35,
    'name' => 'Ver clientes',
    'key_name' => 'view.customers',
    'created_at' => '2025-02-20 08:30:49',
    'updated_at' => '2025-02-20 08:30:49',
  ),
  35 => 
  array (
    'id' => 36,
    'name' => 'Ver medidas',
    'key_name' => 'view.measures',
    'created_at' => '2026-06-05 00:01:17',
    'updated_at' => '2026-06-05 00:01:18',
  ),
  36 => 
  array (
    'id' => 37,
    'name' => 'Agregar medidas',
    'key_name' => 'create.measures',
    'created_at' => '2026-06-05 00:01:20',
    'updated_at' => '2026-06-05 00:01:20',
  ),
  37 => 
  array (
    'id' => 38,
    'name' => 'Agregar materia prima',
    'key_name' => 'create.rawmaterials',
    'created_at' => '2026-06-04 23:49:34',
    'updated_at' => '2026-06-04 23:49:35',
  ),
  38 => 
  array (
    'id' => 39,
    'name' => 'Ver materias primas',
    'key_name' => 'view.rawmaterials',
    'created_at' => '2026-06-04 23:50:31',
    'updated_at' => '2026-06-04 23:50:32',
  ),
  39 => 
  array (
    'id' => 40,
    'name' => 'Ver almacenes',
    'key_name' => 'view.warehouses',
    'created_at' => '2026-06-04 23:51:35',
    'updated_at' => '2026-06-04 23:51:35',
  ),
  40 => 
  array (
    'id' => 41,
    'name' => 'Agregar lotes de materia prima',
    'key_name' => 'create.rawmateriallot',
    'created_at' => '2026-06-04 23:52:12',
    'updated_at' => '2026-06-04 23:52:13',
  ),
  41 => 
  array (
    'id' => 44,
    'name' => 'Agregar almacenes',
    'key_name' => 'create.warehouses',
    'created_at' => '2026-06-04 23:53:33',
    'updated_at' => '2026-06-04 23:53:35',
  ),
  42 => 
  array (
    'id' => 45,
    'name' => 'Agregar recetas',
    'key_name' => 'create.recipes',
    'created_at' => '2026-06-04 23:54:52',
    'updated_at' => '2026-06-04 23:54:53',
  ),
  43 => 
  array (
    'id' => 46,
    'name' => 'Ver recetas',
    'key_name' => 'view.recipes',
    'created_at' => '2026-06-04 23:55:25',
    'updated_at' => '2026-06-04 23:55:26',
  ),
  44 => 
  array (
    'id' => 47,
    'name' => 'Agregar órdenes de producción',
    'key_name' => 'create.productionorders',
    'created_at' => '2026-06-04 23:56:23',
    'updated_at' => '2026-06-04 23:56:24',
  ),
  45 => 
  array (
    'id' => 48,
    'name' => 'Ver órdenes de producción',
    'key_name' => 'view.productionorders',
    'created_at' => '2026-06-04 23:57:01',
    'updated_at' => '2026-06-04 23:57:01',
  ),
  46 => 
  array (
    'id' => 49,
    'name' => 'Ver lotes de materia prima',
    'key_name' => 'view.rawmateriallot',
    'created_at' => '2026-06-05 00:01:15',
    'updated_at' => '2026-06-05 00:01:15',
  ),
  47 => 
  array (
    'id' => 50,
    'name' => 'Agregar lotes de producto',
    'key_name' => 'create.productlot',
    'created_at' => '2026-06-05 00:01:12',
    'updated_at' => '2026-06-05 00:01:12',
  ),
  48 => 
  array (
    'id' => 51,
    'name' => 'Ver lotes de productos',
    'key_name' => 'view.productlot',
    'created_at' => '2026-06-05 00:01:08',
    'updated_at' => '2026-06-05 00:01:08',
  ),
  49 => 
  array (
    'id' => 52,
    'name' => 'Agregar proveedores',
    'key_name' => 'create.suppliers',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  50 => 
  array (
    'id' => 53,
    'name' => 'Ver proveedores',
    'key_name' => 'view.suppliers',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  51 => 
  array (
    'id' => 54,
    'name' => 'Agregar compras',
    'key_name' => 'create.purchase',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  52 => 
  array (
    'id' => 55,
    'name' => 'Ver compras',
    'key_name' => 'view.purchase',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  53 => 
  array (
    'id' => 61,
    'name' => 'Ver Cobranza',
    'key_name' => 'view.accountsreceivable',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  54 => 
  array (
    'id' => 62,
    'name' => 'Crear cobranza',
    'key_name' => 'create.accountsreceivable',
    'created_at' => NULL,
    'updated_at' => NULL,
  ),
  55 => 
  array (
    'id' => 65,
    'name' => 'Eliminar compras',
    'key_name' => 'delete.purchase',
    'created_at' => '2026-11-27 10:47:22',
    'updated_at' => '2026-11-27 10:47:22',
  ),
), 200) as $chunk) {
            DB::table('permissions')->insert($chunk);
        }
    }
}
