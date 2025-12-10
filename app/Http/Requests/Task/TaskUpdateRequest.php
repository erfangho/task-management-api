<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'due_date'    => ['sometimes', 'nullable', 'date'],
            'status'      => ['sometimes', 'nullable', 'in:pending,completed'],
            'assigned_to' => ['sometimes', 'nullable', 'exists:users,id'],
        ];
    }
}
