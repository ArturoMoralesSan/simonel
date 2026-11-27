<?php

namespace App\Exceptions;

use Exception;

/**
 * Error de regla de negocio (sin existencia, crédito no autorizado, etc.).
 * Su mensaje está pensado para mostrarse al usuario tal cual.
 */
class BusinessException extends Exception
{
}
