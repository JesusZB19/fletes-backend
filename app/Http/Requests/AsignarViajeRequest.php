<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AsignarViajeRequest extends FormRequest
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
            'id_chofer' => ['required', 'integer', 'exists:choferes,id'],
            'id_vehiculo' => ['required', 'integer', 'exists:vehiculos,id'],
            'fecha_asignacion' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'odometro_inicio' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'odometro_fin' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
        ];
    }
}
