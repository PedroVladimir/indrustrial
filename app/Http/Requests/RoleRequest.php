<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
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
            'role' => 'required|exists:roles,name'
        ];
    }
    public function messages()
    {
        return [
            'role.required' => 'El campo de rol es obligatorio.', // Mensaje si el campo `role` está vacío
            'role.exists' => 'El rol seleccionado no es válido.', // Mensaje si el rol no existe en la tabla `roles`
        ];
    }
}
