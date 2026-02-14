<?php

namespace App\Http\Requests\Api\Task;

use App\Enum\TaskStatusEnum;
use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateTaskStatusRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(TaskStatusEnum::getValues())],
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => __('Status'),
        ];
    }
}
