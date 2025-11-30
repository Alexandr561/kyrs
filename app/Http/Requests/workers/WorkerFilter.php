<?php

namespace App\Http\Requests\workers;

use Illuminate\Foundation\Http\FormRequest;

class WorkerFilter extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string',
            'surname' => 'nullable|string',
            'email' => 'nullable|string',
            'from' => 'nullable|integer|min:0',
            'to' => 'nullable|integer|min:0',
            'is_married' => 'nullable|boolean ',
        ];
    }

    public function messages()
    {
        return [
            'from.integer' => 'Это поле должно быть числом',
            'to.integer' => 'Это поле должно быть числом'
        ];
    }
}
