<?php

namespace App\Http\Requests\Api\Task;

use App\Http\Requests\Api\BaseApiRequest;

class StoreTaskRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['required', 'date', 'after:now'],
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title'       => __('Title'),
            'description' => __('Description'),
            'due_date'    => __('Due Date'),
            'assigned_to' => __('Assigned To'),
        ];
    }
}
