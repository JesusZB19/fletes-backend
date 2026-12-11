<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVehiculoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'placa' => ['required', 'string', 'max:255', 'unique:vehiculos,placa'],
            'id_tipo_vehiculo' => ['required', 'integer', 'exists:tipos_vehiculo,id'],
            'capacidad' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'id_estatus_vehiculo' => ['required', 'integer', 'exists:estatus_vehiculos,id'],
        ];
    }
}
