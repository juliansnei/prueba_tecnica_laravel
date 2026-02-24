<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Services\EntidadService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
    use App\Traits\ApiResponse;

class EntidadController extends Controller

{
    use ApiResponse;


    public function __construct(private readonly EntidadService $entidadservice)
    {
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = $this->entidadservice->getAll();
        return $this->success($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            
            'nombre' => 'required|string|max:191',
            'nit' => 'required|string|max:191',
            'direccion' => 'nullable|string|max:191',
            'telefono' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191',
        ]);

        $entidad = $this->entidadservice->create($validatedData);
        return $this->success($entidad, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $entidad = $this->entidadservice->show($id);

        return $this->success($entidad, 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       

        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
        ]);
        // llama al service
     $updated =   $this->entidadservice->update($validatedData,$id);
     return $this->success($updated);
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $entidad = $this->entidadservice->delete($id);
        return $this->success($entidad, 200, "Registro borrado");
    }
}
