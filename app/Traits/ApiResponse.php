<?php

namespace App\Traits;

trait ApiResponse {

    /**
     * Retorna una respuesta exitosa en formato JSON.
     *
     * @param mixed 
     * @param int|null
     * @param string|null 
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function success(mixed $data, ?int $status = 200, ?string $message = null) {
        $default = "Data retornada exitosamente";

        return response()->json(
            [
                'status'  => 'success',                  
                'message' => $message ?? $default,       
                'data'    => $data                      
            ],
            $status 
        );
    }

    /**
     * Retorna una respuesta de error en formato JSON.
     *
     * @param mixed 
     * @param int|null 
     * @param string|null
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function error(mixed $data, ?int $status = 404, ?string $message = null) {
        $default = "Data no retornada";
        return response()->json(
            [
                'status'  => 'error',                 
                'message' => $message ?? $default,       
                'data'    => $data                      
            ],
            $status
        );
    }
}