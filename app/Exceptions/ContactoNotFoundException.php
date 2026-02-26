<?php

namespace App\Exceptions;

use Exception;


class ContactoNotFoundException extends Exception
{
    /**
     *
     * @param string|null $message
     * @param int|null $code
     */
    public function __construct(
        ?string $message = "Contacto no encontrado",
        ?int $code = 404
    ){
        parent::__construct($message, $code);
    }
}