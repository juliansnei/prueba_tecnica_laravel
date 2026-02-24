<?php

namespace App\Services;

use App\Exceptions\EntidadNotFoundException;
use App\Models\Entidad;
use Illuminate\Support\Facades\Log;

class EntidadService {

    public function getAll() {
        $entidades = Entidad::all();
        return $entidades;
    }

    public function create(array $data) {
        $entidad = Entidad::create($data);
        return $entidad;
    }

    public function show(int $id){
        $entidad = Entidad::find($id);
         if(!$entidad) {
          throw new EntidadNotFoundException("Entidad no encontrada");  
         }
         return $entidad;
    }

    public function update(array $data, int $id){
        $entidad = Entidad::find($id);
        if(!$entidad){
            throw new EntidadNotFoundException("No se encontró la entidad");
        }
        $entidad->update($data);
        Log::info("entidad devuelta luego de actualizar",[$entidad]);
        // $entidad->refresh();

        return $entidad;
    }
    public function delete(int $id){
        $entidad = Entidad::find($id);

        if (!$entidad) {
            throw new EntidadNotFoundException("No se encontro la entidad");
        }
        $entidad->delete();

        return $entidad;
    }
}