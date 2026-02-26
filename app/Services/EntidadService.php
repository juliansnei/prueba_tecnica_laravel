<?php

namespace App\Services;

use App\Exceptions\EntidadNotFoundException;
use App\Models\Entidad;
use Illuminate\Support\Facades\Log;

/**
 * EntidadService

 * Sigue el patrón:
 * Controller → Service → Model
 *
 * El Service:
 * - Encapsula la lógica
 * - Evita sobrecargar el controlador
 * - Permite reutilizar código
 * - Facilita testing
 */
class EntidadService {

    /**
     * Obtener todas las entidades con sus contactos.
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll() {

        $entidades = Entidad::with('contactos')->get();
        return $entidades;
    }

    /**
     * Buscar una entidad por ID.
     *      
     * @param int $id
     * @return Entidad|null
     */
    public function findOne(int $id) {

        $entidad = Entidad::find($id);
        Log::info("Entidad encontrada", [$entidad]);

        return $entidad;
    }

    /**
     * Crear una nueva entidad.
     *
     * @param array $data
     * @return Entidad
     */
    public function create(array $data) {
        $entidad = Entidad::create($data);
        return $entidad;
    }

    /**
     * Mostrar una entidad por ID.
     * Lanza excepción si no existe.
     *
     * @param int $id
     * @return Entidad
     * @throws EntidadNotFoundException
     */
    public function show(int $id){

        $entidad = Entidad::find($id);
        if(!$entidad) {
            throw new EntidadNotFoundException("Entidad no encontrada");
        }
        return $entidad;
    }

    /**
     * Actualizar una entidad existente.
     *
     * @param array $data
     * @param int $id
     * @return Entidad
     * @throws EntidadNotFoundException
     */
    public function update(array $data, int $id){

        $entidad = Entidad::find($id);
        if(!$entidad){
            throw new EntidadNotFoundException("No se encontró la entidad");
        }
        $entidad->update($data);
        return $entidad;
    }

    /**
     * Eliminar una entidad por ID.
     *
     * @param int $id
     * @return Entidad
     * @throws EntidadNotFoundException
     */
    public function delete(int $id){

        $entidad = Entidad::find($id);
        if (!$entidad) {
            throw new EntidadNotFoundException("No se encontró la entidad");
        }
        $entidad->delete();
        return $entidad;
    }

    /**
     * Eliminar múltiples entidades.
     * @param array $ids
     * @return array
     */
    public function deletes(array $ids){
        $deleted = Entidad::whereIn('id', $ids)->delete();
        return [
            'delete_count' => $deleted, 
            'ids_delete' => $ids         
        ];
    }
}