<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatEntidad extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

       /**
     * Reglas de validación
     */
    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string','unique:entidades' ,'max:15'],
            'nit'       => ['required', 'string', 'min:2'],
            'telefono'  => ['nullable', 'string'],
            'direccion' => ['nullable', 'string'],
        ];
    }

    /**
     * Mensajes personalizados en español
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            
            'nombre.unique' => 'El nombre Ya existe.',
            'nombre.max'      => 'El nombre no puede tener más de 15 caracteres.',

            'nit.required'    => 'El NIT es obligatorio.',
            'nit.min'         => 'El NIT debe tener al menos 2 caracteres.',

            'telefono.string' => 'El teléfono debe ser un texto válido.',
            'direccion.string'=> 'La dirección debe ser un texto válido.',
        ];
    }

    /**
     * Nombres amigables de atributos
     */
    public function attributes(): array
    {
        return [
            'nombre'    => 'nombre',
            'nit'       => 'NIT',
            'telefono'  => 'teléfono',
            'direccion' => 'dirección',
        ];
    }
}
