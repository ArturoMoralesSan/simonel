<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Las rutas que usa el panel (notificaciones, inventario, código postal)
| viven en routes/web.php dentro del grupo "auth", con el prefijo /api,
| para que requieran sesión iniciada.
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
