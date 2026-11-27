<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class RolesTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('roles')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'superadmin',
    'key_name' => 'superadmin',
    'created_at' => '2026-05-09 00:58:48',
    'updated_at' => '2026-05-09 00:58:49',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'customer',
    'key_name' => 'customer',
    'created_at' => '2026-05-13 20:19:14',
    'updated_at' => '2026-05-13 20:19:15',
  ),
  2 => 
  array (
    'id' => 10,
    'name' => 'Administrador',
    'key_name' => 'admin',
    'created_at' => '2026-06-05 01:14:43',
    'updated_at' => '2026-06-05 01:14:43',
  ),
  3 => 
  array (
    'id' => 11,
    'name' => 'Vendedores',
    'key_name' => 'vendedores',
    'created_at' => '2026-07-14 14:20:35',
    'updated_at' => '2026-07-14 14:20:35',
  ),
  4 => 
  array (
    'id' => 12,
    'name' => 'Producción',
    'key_name' => 'produccion',
    'created_at' => '2026-07-14 14:24:12',
    'updated_at' => '2026-07-14 14:24:12',
  ),
  5 => 
  array (
    'id' => 13,
    'name' => 'Vendedor minorista',
    'key_name' => 'vendedor-minorista',
    'created_at' => '2026-08-21 22:24:07',
    'updated_at' => '2026-08-21 22:24:07',
  ),
), 200) as $chunk) {
            DB::table('roles')->insert($chunk);
        }
    }
}
