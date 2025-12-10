<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('tasks.create') || $this->user()?->can('tasks.manage');
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['nullable', 'date'],
            'status'      => ['nullable', 'in:pending,completed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }
}
