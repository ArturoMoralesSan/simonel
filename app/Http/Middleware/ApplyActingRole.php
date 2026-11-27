<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Permite que un superadmin "actúe como" otro rol durante su sesión
 * sin modificar su rol real en la base de datos. Al cerrar sesión
 * vuelve automáticamente a su rol real.
 */
class ApplyActingRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $actingRoleId = $request->session()->get('acting_role_id');

        // Sin rol de sesión: aseguramos que el usuario use su rol real.
        if ($user && !$actingRoleId && $user->actingRoleId) {
            $user->actingRoleId = null;
            $user->role_id = $user->getOriginal('role_id');
            $user->unsetRelation('role');
        }

        if ($user && $actingRoleId) {
            if ($user->canSwitchRole()) {
                $user->actingRoleId = $actingRoleId;
                $user->role_id = $actingRoleId;
                $user->unsetRelation('role');
            } else {
                $request->session()->forget('acting_role_id');
            }
        }

        return $next($request);
    }
}
