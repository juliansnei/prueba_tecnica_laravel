<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
 use App\Traits\ApiResponse;

class Handler extends ExceptionHandler


{

use ApiResponse;
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
       $this->renderable(function (EntidadNotFoundException $e, $request) {
        return $this->error([],404,$e->getMessage());
    });
    }
}
