<?php

namespace App\Http\Controllers;

use App\Services\ContactoService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    use ApiResponse;

    
    public function __construct(
        private readonly ContactoService $contactoService
    ) {}

    /**
     * Listar todos los contactos
     * GET /contactos
     */
    public function index()
    {
        $data = $this->contactoService->getAll();
        return $this->success($data);
    }

    /**
     * Crear un nuevo contacto
     * POST /contactos
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:191|unique:contactos,nombre',
            'email' => 'nullable|email|max:191|unique:contactos,email',
            'telefono' => 'nullable|string|max:191',
            'direccion' => 'nullable|string|max:191',
            'notas' => 'nullable|string|max:191',
            'entidad_id' => 'required|exists:entidades,id',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|string|max:191',
        ]);
        $validatedData['fecha_nacimiento'] = Carbon::parse($validatedData['fecha_nacimiento'])->format('Y-m-d');
        $contacto = $this->contactoService->create($validatedData);

        return $this->success($contacto, 201, "Contacto creado correctamente");
    }

    /**
     * Mostrar un contacto específico
     * GET /contactos/{id}
     */
    public function show(int $id)
    {
        $contacto = $this->contactoService->show($id);
        return $this->success($contacto);
    }

    /**
     * Actualizar un contacto existente
     * PUT /contactos/{id}
     */
    public function update(Request $request, int $id)
    {
        // Validamos solo los campos que vienen (sometimes)
        $validatedData = $request->validate([
            'nombre' => 'sometimes|string|max:191',
            'email' => 'nullable|email|max:191',
            'telefono' => 'nullable|string|max:191',
            'direccion' => 'nullable|string|max:191',
            'notas' => 'nullable|string|max:191',
            'entidad_id' => 'sometimes|exists:entidades,id',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|string|max:191',
        ]);

        $updated = $this->contactoService->update($validatedData, $id);
        return $this->success($updated, 200, "Contacto actualizado correctamente");
    }

    /**
     * Eliminar un contacto
     * DELETE /contactos/{id}
     */

    public function delete(Request $request){
    $validated = $request->validate([
        'ids' => ['required', 'array'],
        'ids.*' => ['integer', 'exists:contactos,id'],
    ]);

    $response = $this->contactoService->deletes($validated['ids']);

    return $this->success($response, 200, "Contactos eliminados");
}
    public function destroy(int $id)
    {
        $contacto = $this->contactoService->delete($id);
        return $this->success($contacto, 200, "Registro borrado correctamente");
    }
}