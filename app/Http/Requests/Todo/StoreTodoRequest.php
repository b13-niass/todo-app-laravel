<?php

namespace App\Http\Requests\Todo;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:personal,work,other'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'completed' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title is required.',
            'title.max' => 'The title cannot exceed 255 characters.',
            'type.required' => 'Please select a type for this todo.',
            'type.in' => 'The type must be one of: personal, work, or other.',
            'due_date.required' => 'The deadline is required.',
            'due_date.after_or_equal' => 'The deadline cannot be in the past.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'completed' => $this->boolean('completed'),
        ]);
    }
}
