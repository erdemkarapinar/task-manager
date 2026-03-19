<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'sometimes|boolean'
        ];
    }
    public function messages(): array{
        return [
            'title.required' => 'Task başlığı zorunludur.',
            'title.string' => 'Task başlığı metin olmalıdır.',
            'title.max' => 'Task başlığı en fazla 255 karakter olabilir.'
        ];
    }
}
