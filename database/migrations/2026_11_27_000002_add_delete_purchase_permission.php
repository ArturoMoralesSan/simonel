<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Permiso propio para eliminar compras. Se asigna a los roles que hoy
 * pueden agregar compras, para que nadie pierda acceso.
 */
class AddDeletePurchasePermission extends Migration
{
    public function up()
    {
        // Base nueva (sin catálogos): el permiso lo trae PermissionsTableSeeder.
        if (!DB::table('permissions')->exists()) {
            return;
        }

        if (DB::table('permissions')->where('key_name', 'delete.purchase')->exists()) {
            return;
        }

        $now = now();

        $permissionId = DB::table('permissions')->insertGetId([
            'name' => 'Eliminar compras',
            'key_name' => 'delete.purchase',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $createPurchaseId = DB::table('permissions')
            ->where('key_name', 'create.purchase')
            ->value('id');

        $roleIds = DB::table('permission_role')
            ->where('permission_id', $createPurchaseId)
            ->pluck('role_id');

        DB::table('permission_role')->insert(
            $roleIds->map(fn ($roleId) => [
                'permission_id' => $permissionId,
                'role_id' => $roleId,
            ])->all()
        );

        Cache::forget('acl.permission-roles');
    }

    public function down()
    {
        $id = DB::table('permissions')->where('key_name', 'delete.purchase')->value('id');

        if ($id) {
            DB::table('permission_role')->where('permission_id', $id)->delete();
            DB::table('permissions')->where('id', $id)->delete();
        }

        Cache::forget('acl.permission-roles');
    }
}
