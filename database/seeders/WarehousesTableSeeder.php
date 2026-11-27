<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class WarehousesTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('warehouses')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Prueba',
    'warehouse_type' => 'Materia prima',
    'temperature' => NULL,
    'active' => 1,
    'created_at' => '2026-09-01 22:09:37',
    'updated_at' => '2026-09-01 22:10:13',
    'deleted_at' => '2026-09-01 22:10:13',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Pre/ventas',
    'warehouse_type' => 'Productos terminados',
    'temperature' => NULL,
    'active' => 1,
    'created_at' => '2026-09-07 20:16:49',
    'updated_at' => '2026-09-10 06:21:18',
    'deleted_at' => NULL,
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Congelados',
    'warehouse_type' => 'Congelador',
    'temperature' => NULL,
    'active' => 1,
    'created_at' => '2026-09-07 20:41:32',
    'updated_at' => '2026-09-10 06:20:01',
    'deleted_at' => NULL,
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Insumos y Materias',
    'warehouse_type' => 'Materia prima',
    'temperature' => NULL,
    'active' => 1,
    'created_at' => '2026-09-10 06:27:20',
    'updated_at' => '2026-09-10 06:27:20',
    'deleted_at' => NULL,
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Ventas Gral',
    'warehouse_type' => 'Zona de ventas',
    'temperature' => NULL,
    'active' => 1,
    'created_at' => '2026-09-10 06:29:04',
    'updated_at' => '2026-09-10 06:29:04',
    'deleted_at' => NULL,
  ),
), 200) as $chunk) {
            DB::table('warehouses')->insert($chunk);
        }
    }
}
