<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use App\Traits\ApiResponse;
use App\Exceptions\EntidadNotFoundException;
use App\Exceptions\ContactoNotFoundException;
use Illuminate\Validation\ValidationException;


class Handler extends ExceptionHandler
{
    use ApiResponse;

 
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

   
    public function register(): void
    {
       
        $this->renderable(function (EntidadNotFoundException $e, $request) {
            return $this->error(
                [],
                404,
                $e->getMessage()
            );
        });

      
        $this->renderable(function (ContactoNotFoundException $e, $request) {
            return $this->error(
                [],
                404,
                $e->getMessage()
            );
        });

    
        $this->renderable(function (ValidationException $e, $request) {
            return $this->error(
                $e->errors(),  
                422,
                "Errores de validación"
            );
        });
    }
}