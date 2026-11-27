<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class MeasuresTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('measures')->exists()) {
            return;
        }

        foreach (array_chunk(array (
), 200) as $chunk) {
            DB::table('measures')->insert($chunk);
        }
    }
}
