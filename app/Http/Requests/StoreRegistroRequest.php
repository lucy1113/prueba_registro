<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo_registro' => ['nullable', 'string', 'max:1'],
            'asunto_largo' => ['required', 'string', 'max:1000'],
            'cbu' => ['required', 'string', 'max:30'],
            'legajo' => ['required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'asunto_largo.required' => 'El asunto es obligatorio.',
            'cbu.required' => 'El CBU es obligatorio.',
            'legajo.required' => 'El legajo es obligatorio.',
        ];
    }
}
