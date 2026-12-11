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
            'tipo' => ['sometimes', 'required', 'string', 'max:255'],
            'capacidad' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'estatus' => ['sometimes', 'required', 'string', 'max:30'],
        ];
    }
}
