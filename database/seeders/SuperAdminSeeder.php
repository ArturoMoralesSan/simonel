<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Crea el primer superadmin en una instalación nueva.
 * Los datos salen del .env (nunca del código):
 *
 *   SUPERADMIN_EMAIL=...
 *   SUPERADMIN_PASSWORD=...
 */
class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('users')->exists()) {
            return;
        }

        $email = env('SUPERADMIN_EMAIL');
        $password = env('SUPERADMIN_PASSWORD');

        if (!$email || !$password) {
            $this->command->warn(
                'No se creó el superadmin: define SUPERADMIN_EMAIL y SUPERADMIN_PASSWORD en .env ' .
                'y corre: php artisan db:seed --class=SuperAdminSeeder'
            );

            return;
        }

        $roleId = DB::table('roles')->where('key_name', 'superadmin')->value('id');

        DB::table('users')->insert([
            'name' => 'Superadmin',
            'username' => 'superadmin',
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $roleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Superadmin creado: {$email}");
    }
}
