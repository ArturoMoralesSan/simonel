<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Mapa key_name => [role_id, ...] en caché. Se limpia al cambiar
        // roles o permisos (ver Permission::flushCache()).
        foreach (Permission::rolesMap() as $keyName => $roleIds) {
            Gate::define($keyName, function ($user) use ($roleIds) {
                return in_array((int) $user->role_id, $roleIds, true);
            });
        }

        Gate::before(function ($user, $ability) {
            // Regla de negocio: admin y superadmin pueden hacer todo.
            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return true;
            }
        });
    }
}
