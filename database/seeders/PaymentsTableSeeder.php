<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class PaymentsTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('payments')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'id' => 5,
    'name' => 'Efectivo',
    'key_name' => 'efectivo',
    'created_at' => '2026-05-13 17:26:40',
    'updated_at' => '2026-05-13 17:26:40',
  ),
  1 => 
  array (
    'id' => 6,
    'name' => 'Transferencia',
    'key_name' => 'transferencia',
    'created_at' => '2026-05-13 17:26:48',
    'updated_at' => '2026-05-13 17:26:48',
  ),
  2 => 
  array (
    'id' => 7,
    'name' => 'Tarjeta debito / crédito',
    'key_name' => 'tarjeta-debito-credito',
    'created_at' => '2026-05-13 17:27:07',
    'updated_at' => '2026-05-13 17:27:07',
  ),
  3 => 
  array (
    'id' => 9,
    'name' => 'Crédito Simonel',
    'key_name' => 'credito-simonel',
    'created_at' => '2026-07-08 23:48:58',
    'updated_at' => '2026-07-08 23:48:58',
  ),
), 200) as $chunk) {
            DB::table('payments')->insert($chunk);
        }
    }
}
