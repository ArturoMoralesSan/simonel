<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Permission extends Model
{
    const CACHE_KEY = 'acl.permission-roles';

    protected static function booted()
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * A permission can be applied to many roles.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    */

    /**
     * key_name => [role_id, ...]
     */
    public static function rolesMap(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                return static::with('roles:id')
                    ->get()
                    ->mapWithKeys(fn ($permission) => [
                        $permission->key_name => $permission->roles
                            ->pluck('id')
                            ->map(fn ($id) => (int) $id)
                            ->all(),
                    ])
                    ->all();
            });
        } catch (\Throwable $e) {
            // Instalación nueva o base sin tablas: no tumbar la app.
            Log::warning('No se pudieron cargar los permisos: ' . $e->getMessage());

            return [];
        }
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
