<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Acciones reservadas a admin y superadmin (por ejemplo, asignar
 * inventario a vendedores).
 */
class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user && ($user->isSuperAdmin() || $user->isAdmin()), 403);

        return $next($request);
    }
}
