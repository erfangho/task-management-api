<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('tasks.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'status'      => ['nullable', 'in:pending,completed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'created_by'  => ['nullable', 'exists:users,id'],
            'due_from'    => ['nullable', 'date'],
            'due_to'      => ['nullable', 'date'],
            'search'      => ['nullable', 'string'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
