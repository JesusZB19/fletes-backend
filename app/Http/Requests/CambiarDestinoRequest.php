<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CambiarDestinoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_ubicacion_destino' => ['required', 'integer', 'exists:ubicaciones,id'],
            'id_ruta' => ['sometimes', 'required', 'integer', 'exists:rutas,id'],
            'fecha_asignacion' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ];
    }
}
