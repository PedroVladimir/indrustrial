<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MateriasPRimasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_rubro' => 'required|numeric',
            'descripcion' => 'required|string|min:3',
            'unidad' => 'required',
            'actividad' => 'required|string|min:5',
        ];
    }
    public function messages()
    {
        return [
            'id_rubro.required' => 'El número de rubro es obligatorio.',
            'id_rubro.numeric' => 'El número de rubro debe ser un valor numérico.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 3 caracteres.',
            'unidad.required' => 'Debe seleccionar una unidad.',
            'actividad.required' => 'La actividad es obligatoria.',
            'actividad.min' => 'La actividad debe tener al menos 5 caracteres.',
            'actividad.string' => 'La actividad debe ser una cadena de texto.',
        ];
    }
}
