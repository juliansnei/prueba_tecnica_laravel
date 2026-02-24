<?php

namespace App\Exceptions;

use Exception;

class EntidadNotFoundException extends Exception
{
    public function __construct(
        ?string $message = "Entidad no encontrada",
        ?int $code = 404
    ){
        parent::__construct($message, $code);
    }
}