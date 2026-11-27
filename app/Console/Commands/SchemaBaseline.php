<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Se corre UNA vez en cada base que ya existía antes de usar migraciones
 * (local y producción). Marca la base como "ya tiene el esquema" para que
 * `php artisan migrate` no intente cargar database/schema/mysql-schema.dump
 * encima de tablas que ya existen, y solo corra las migraciones nuevas.
 */
class SchemaBaseline extends Command
{
    protected $signature = 'simonel:baseline';

    protected $description = 'Marca una base existente como base del esquema para poder usar migraciones';

    const BASELINE = '0000_00_00_000000_esquema_base';

    public function handle()
    {
        if (!Schema::hasTable('permissions')) {
            $this->error('Esta base está vacía. Para una instalación nueva usa: php artisan migrate --seed');

            return 1;
        }

        if (!Schema::hasTable('migrations')) {
            Schema::create('migrations', function ($table) {
                $table->increments('id');
                $table->string('migration');
                $table->integer('batch');
            });
        }

        if (DB::table('migrations')->where('migration', self::BASELINE)->exists()) {
            $this->info('La base ya estaba marcada. Ahora puedes correr: php artisan migrate');

            return 0;
        }

        DB::table('migrations')->insert([
            'migration' => self::BASELINE,
            'batch' => 0,
        ]);

        $this->info('Listo. Ahora corre: php artisan migrate');

        return 0;
    }
}
