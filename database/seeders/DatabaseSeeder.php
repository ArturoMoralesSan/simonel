<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Catálogos base para una instalación nueva. El orden importa por las
     * llaves foráneas (por ejemplo, el menú depende de los permisos).
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            PermissionRoleTableSeeder::class,
            PaymentsTableSeeder::class,
            DashboardSectionsTableSeeder::class,
            DashboardSubmenusTableSeeder::class,
            DashboardLinksTableSeeder::class,
            WarehousesTableSeeder::class,
            TypesTableSeeder::class,
            MeasuresTableSeeder::class,
            CutsTableSeeder::class,
            SuperAdminSeeder::class,
        ]);
    }
}
