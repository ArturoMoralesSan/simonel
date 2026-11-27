<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class DashboardSectionsTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('dashboard_sections')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'ACL',
    'tile' => 'acl.svg',
    'order' => 1,
    'route' => '	
agregar-usuario',
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Producción',
    'tile' => 'production.svg',
    'order' => 4,
    'route' => 'agregar-materia-prima',
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Ventas',
    'tile' => 'sale.svg',
    'order' => 6,
    'route' => 'agregar-venta',
    'created_at' => '2025-01-26 04:15:06',
    'updated_at' => '2025-01-26 04:15:06',
  ),
  3 => 
  array (
    'id' => 5,
    'name' => 'Inventario',
    'tile' => 'inventory.svg',
    'order' => 7,
    'route' => 'agregar-inventario-clientes',
    'created_at' => '2026-05-21 17:36:30',
    'updated_at' => '2026-05-21 17:36:31',
  ),
  4 => 
  array (
    'id' => 8,
    'name' => 'Proveedores',
    'tile' => 'suppliers.svg',
    'order' => 2,
    'route' => 'agregar-proveedores',
    'created_at' => '2026-06-16 13:53:14',
    'updated_at' => '2026-06-16 13:53:15',
  ),
  5 => 
  array (
    'id' => 9,
    'name' => 'Compras',
    'tile' => 'sale.svg',
    'order' => 5,
    'route' => 'agregar-compras',
    'created_at' => '2026-08-17 19:59:48',
    'updated_at' => '2026-08-17 19:59:50',
  ),
  6 => 
  array (
    'id' => 10,
    'name' => 'Clientes',
    'tile' => 'clients.svg',
    'order' => 3,
    'route' => 'agregar-cliente',
    'created_at' => '2026-08-17 19:59:52',
    'updated_at' => '2026-08-17 19:59:55',
  ),
  7 => 
  array (
    'id' => 11,
    'name' => 'Cobranza',
    'tile' => 'sale.svg',
    'order' => 8,
    'route' => 'cuentas-pendientes',
    'created_at' => '2026-08-17 19:59:57',
    'updated_at' => '2026-08-17 20:00:00',
  ),
  8 => 
  array (
    'id' => 12,
    'name' => 'Reportes',
    'tile' => 'sales.svg',
    'order' => 9,
    'route' => 'reportes',
    'created_at' => '2026-08-17 20:00:03',
    'updated_at' => '2026-08-17 20:00:08',
  ),
), 200) as $chunk) {
            DB::table('dashboard_sections')->insert($chunk);
        }
    }
}
