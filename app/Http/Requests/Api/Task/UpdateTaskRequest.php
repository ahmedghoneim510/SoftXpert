<?php

namespace App\Http\Requests\Api\Task;

use App\Http\Requests\Api\BaseApiRequest;

class UpdateTaskRequest extends BaseApiRequest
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
            'due_date'    => ['sometimes', 'required', 'date', 'after:now'],
            'assigned_to' => ['sometimes', 'required', 'integer', 'exists:users,id'],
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
