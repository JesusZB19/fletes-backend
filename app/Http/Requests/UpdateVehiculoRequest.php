<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehiculoRequest extends FormRequest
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
            'placa' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('vehiculos', 'placa')->ignore($this->route('vehiculo')),
            ],
            'id_tipo_vehiculo' => [
                'sometimes',
                'required',
                'integer',
                'exists:tipos_vehiculo,id',
            ],
            'capacidad' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'id_estatus_vehiculo' => [
                'sometimes',
                'required',
                'integer',
                'exists:estatus_vehiculos,id',
            ],
        ];
    }
}
