<?php

namespace App\Exceptions;

use Exception;


class EntidadNotFoundException extends Exception
{
    /**
     *
     * @param string|null $message Mensaje personalizado
     * @param int|null $code Código HTTP (por defecto 404)
     */
    public function __construct(
        ?string $message = "Entidad no encontrada",
        ?int $code = 404
    ){
        parent::__construct($message, $code);
    }
}