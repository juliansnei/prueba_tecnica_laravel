<?php

namespace App\Services;

use App\Exceptions\EntidadNotFoundException;
use App\Models\Contacto;
use Illuminate\Support\Facades\Log;

class ContactoService {

    public function getAll() {
        $contactos = Contacto::all();
        return $contactos;
    }

    public function create(array $data) {
        $contacto = Contacto::create($data);
        return $contacto;
    }

    public function show(int $id){
        $contacto = Contacto::find($id);
         if(!$contacto) {
          throw new EntidadNotFoundException("Entidad no encontrada");  
         }
         return $contacto;
    }

    public function update(array $data, int $id){
        $contacto = Contacto::find($id);
        if(!$contacto){
            throw new EntidadNotFoundException("No se encontró la entidad");
        }
        $contacto->update($data);
        Log::info("entidad devuelta luego de actualizar",[$contacto]);

        return $contacto;
    }
    public function delete(int $id){
        $contacto = Contacto::find($id);

        if (!$contacto) {
            throw new EntidadNotFoundException("No se encontro la entidad");
        }
        $contacto->delete();

        return $contacto;
    }
}