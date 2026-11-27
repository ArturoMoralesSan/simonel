<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Throwable;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Mensaje para el usuario a partir de una excepción: las de negocio
     * se muestran tal cual; las técnicas se registran en el log y se
     * muestra un mensaje genérico.
     */
    protected function userErrorMessage(Throwable $e, string $prefix = ''): string
    {
        if ($e instanceof BusinessException) {
            return trim($prefix . ' ' . $e->getMessage());
        }

        report($e);

        return trim(
            $prefix . ' Ocurrió un error inesperado. ' .
            'Quedó registrado; si se repite, avisa al administrador.'
        );
    }
}
