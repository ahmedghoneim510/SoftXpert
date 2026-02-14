<?php

namespace App\Http\Requests\Api\Task;

use App\Http\Requests\Api\BaseApiRequest;

class AddTaskDependencyRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'depends_on_task_id' => ['required', 'integer', 'exists:tasks,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'depends_on_task_id' => __('Dependency Task'),
        ];
    }
}
