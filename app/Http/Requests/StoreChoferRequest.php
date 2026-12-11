<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreChoferRequest extends FormRequest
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
            'licencia' => ['required', 'string', 'max:255', 'unique:choferes,licencia'],
            'telefono' => ['required', 'string', 'max:30'],
            'id_estatus_chofer' => ['required', 'integer', 'exists:estatus_choferes,id'],
        ];
    }
}
