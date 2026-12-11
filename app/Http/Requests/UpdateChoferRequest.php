<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChoferRequest extends FormRequest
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
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'licencia' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('choferes', 'licencia')->ignore($this->route('chofer')),
            ],
            'telefono' => ['sometimes', 'required', 'string', 'max:30'],
            'id_estatus_chofer' => ['sometimes', 'required', 'integer', 'exists:estatus_choferes,id'],
        ];
    }
}
