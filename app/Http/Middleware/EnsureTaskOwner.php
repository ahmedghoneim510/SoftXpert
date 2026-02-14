<?php

namespace App\Http\Middleware;

use App\Enum\UsersTypesEnum;
use App\Models\Task;
use App\Traits\ApiResponseTrait;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTaskOwner
{
    use ApiResponseTrait;
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $taskId = $request->route('task');
        if ($user->type === UsersTypesEnum::MANAGER) {
            return $next($request);
        }
        $task = Task::find($taskId);
        if (!$task || $task->assigned_to != $user->id) {
            return $this->response(
                message: __('You can only modify tasks assigned to you.'),
                status: 403
            );
        }

        return $next($request);
    }
}
