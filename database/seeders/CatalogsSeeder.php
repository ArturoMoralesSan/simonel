<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogos base para una instalación nueva: roles, permisos, permisos por
 * rol, formas de pago y menú del panel. Los datos salen de
 * database/seeders/sql/catalogos.sql, exportado de la base en uso.
 */
class CatalogsSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('roles')->exists()) {
            $this->command->warn('Los catálogos ya existen; no se insertó nada.');

            return;
        }

        DB::unprepared(file_get_contents(__DIR__ . '/sql/catalogos.sql'));
    }
}
