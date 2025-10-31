<?php

namespace App\Http\Requests\Todo;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $todo = $this->route('todo');

        return auth()->check() &&
            $todo &&
            auth()->id() === $todo->user_id;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:personal,work,other'],
            'due_date' => ['required', 'date'],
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
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'completed' => $this->boolean('completed'),
        ]);
    }

    public function failedAuthorization()
    {
        abort(403, 'You are not authorized to modify this todo.');
    }
}
