<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatEntidad;
use App\Services\EntidadService;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;


class EntidadController extends Controller
{
   
    use ApiResponse;

    public function __construct(
        private readonly EntidadService $entidadservice
    ) {
    }

    /**
     * Obtener todas las entidades.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Llama al servicio para obtener todas las entidades
        $data = $this->entidadservice->getAll();

        // Devuelve respuesta exitosa con los datos
        return $this->success($data);
    }

    /**
     * Crear una nueva entidad.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CreatEntidad $request)
    {
        // Validación de los datos recibidos en la request
        $validatedData = $request->validated();

        $entidad = $this->entidadservice->create($validatedData);
        return $this->success($entidad, 201);
    }

    /**
     * Mostrar una entidad específica por su ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $entidad = $this->entidadservice->show($id);
        return $this->success($entidad, 200);
    }

    /**
     * Actualizar una entidad existente.
     *
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|string|max:255|unique:entidades,nombre,' . $id,
            'nit' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
        ]);
        $updated = $this->entidadservice->update($validatedData, $id);
        return $this->success($updated);
    }

    /**
     * Eliminar una entidad por ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $entidad = $this->entidadservice->delete($id);
        return $this->success($entidad, 200, "Registro borrado");
    }

    /**
     * Eliminar múltiples entidades.
     *
     * Espera un array de IDs en la request:
     * {
     *    "ids": [1,2,3]
     * }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request)
    {
    
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:entidades,id'],
        ]);
        $response = $this->entidadservice->deletes($validated['ids']);
        return $this->success($response, 200, "Registros borrados");
    }
}