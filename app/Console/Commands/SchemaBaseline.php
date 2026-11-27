<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Se corre UNA vez en cada base que ya existía antes de usar migraciones
 * (local y producción). Registra como ya ejecutadas las migraciones base
 * (2026_11_26_*), que se generaron a partir de esta misma estructura, para
 * que `php artisan migrate` solo corra las migraciones nuevas.
 */
class SchemaBaseline extends Command
{
    protected $signature = 'simonel:baseline';

    protected $description = 'Marca una base existente como ya creada por las migraciones base';

    const BASE_PREFIX = '2026_11_26_';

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

        // Marca de la versión anterior de este comando: ya no se usa.
        DB::table('migrations')->where('migration', '0000_00_00_000000_esquema_base')->delete();

        $base = collect(File::files(database_path('migrations')))
            ->map(fn ($file) => $file->getFilenameWithoutExtension())
            ->filter(fn ($name) => str_starts_with($name, self::BASE_PREFIX))
            ->sort()
            ->values();

        $already = DB::table('migrations')->whereIn('migration', $base)->pluck('migration');
        $missing = $base->diff($already)->values();

        DB::table('migrations')->insert(
            $missing->map(fn ($name) => ['migration' => $name, 'batch' => 0])->all()
        );

        $this->info(
            "Migraciones base registradas: {$missing->count()} nuevas, {$already->count()} ya estaban. " .
            'Ahora corre: php artisan migrate'
        );

        return 0;
    }
}
