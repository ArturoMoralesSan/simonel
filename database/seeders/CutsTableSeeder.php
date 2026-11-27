<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class CutsTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('cuts')->exists()) {
            return;
        }

        foreach (array_chunk(array (
), 200) as $chunk) {
            DB::table('cuts')->insert($chunk);
        }
    }
}
