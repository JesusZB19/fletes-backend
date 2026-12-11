<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRutaRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:255'],
            'id_origen' => [
                'required',
                'integer',
                Rule::exists('ubicaciones', 'id')->where('activo', true),
                'different:id_destino',
            ],
            'id_destino' => [
                'required',
                'integer',
                Rule::exists('ubicaciones', 'id')->where('activo', true),
                'different:id_origen',
            ],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
