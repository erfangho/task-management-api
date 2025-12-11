<?php

namespace App\Http\Requests\Activity;

use Illuminate\Foundation\Http\FormRequest;

class ActivityIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'log_name' => ['nullable', 'string'],
            'causer_id' => ['nullable', 'integer', 'exists:users,id'],
            'search' => ['nullable', 'string'],
        ];
    }
}
