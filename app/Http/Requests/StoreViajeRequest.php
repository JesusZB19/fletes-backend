<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreViajeRequest extends FormRequest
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
            'id_cliente' => ['required', 'integer', 'exists:clientes,id'],
            'id_ruta' => ['required', 'integer', 'exists:rutas,id'],
            'fecha_solicitud' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'fecha_entrega_estimada' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:fecha_solicitud'],
            'descripcion_carga' => ['nullable', 'string'],
            'peso_kg' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'volumen_m3' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'importe_cliente_mxn' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
        ];
    }
}
