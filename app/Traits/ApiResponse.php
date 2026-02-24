<?php

namespace App\Traits;

trait ApiResponse {
    public function success(mixed $data, ?int $status = 200,  ?string $message = null) {
        $defaul = "Data retornada exitosamente";
        return response()->json
        (
        ['status'=>'success', 
        'message'=>$message ?? $defaul,
         'data'=>$data
         ], $status);
    }

       public function error(mixed $data, ?int $status = 404,  ?string $message = null) {
        $defaul = "Data no retornada";
        return response()->json
        (
        ['status'=>'error', 
        'message'=>$message ?? $defaul ,
         'data'=>$data
         ], $status);
    }
} 