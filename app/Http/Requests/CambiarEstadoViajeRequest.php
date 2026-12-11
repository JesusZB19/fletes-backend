<?php

namespace App\Http\Requests;

use App\Models\EstadoViaje;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CambiarEstadoViajeRequest extends FormRequest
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
            'id_estado_viaje' => [
                'required',
                'integer',
                Rule::exists('estado_viajes', 'id'),
            ],
            'motivo_cancelacion' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf(function (): bool {
                    $estado = EstadoViaje::query()->find($this->input('id_estado_viaje'));

                    return $estado?->nombre === 'Cancelado';
                }),
            ],
            'odometro_fin' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
        ];
    }
}
