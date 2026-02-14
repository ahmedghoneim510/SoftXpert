<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Task\AddTaskDependencyRequest;
use App\Http\Requests\Api\Task\StoreTaskRequest;
use App\Http\Requests\Api\Task\UpdateTaskRequest;
use App\Http\Requests\Api\Task\UpdateTaskStatusRequest;
use App\Http\Resources\Api\Task\TaskResource;
use App\Services\Api\TaskService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected TaskService $taskService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'assigned_to', 'due_date_from', 'due_date_to']);
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->listTasks($filters, $perPage);

        return $this->respondWithCollection(TaskResource::collection($tasks));
    }


    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated());
        return $this->response(
            data: new TaskResource($task),
            message: __('Task created successfully'),
            status: 201
        );
    }

    public function show(int $id)
    {
        $task = $this->taskService->getTaskDetails($id);
        return $this->response(data: new TaskResource($task), message: __('Task retrieved successfully'));
    }


    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = $this->taskService->updateTask($id, $request->validated());
        return $this->response(data: new TaskResource($task), message: __('Task updated successfully'));
    }

    public function updateStatus(UpdateTaskStatusRequest $request, $id)
    {
        try {
            $task = $this->taskService->updateTaskStatus($id, $request->validated()['status']);
            return $this->response(
                data: new TaskResource($task),
                message: __('Task status updated successfully')
            );
        } catch (\Exception $e) {
            return $this->response(
                data: null,
                message: $e->getMessage(),
                status: 422
            );
        }
    }


    public function addDependency(AddTaskDependencyRequest $request, $id)
    {
        try {
            $task = $this->taskService->addDependency($id, $request->depends_on_task_id);
            return $this->response(
                data: new TaskResource($task),
                message: __('Task dependency added successfully'),
                status: 201
            );
        } catch (\Exception $e) {
            return $this->response(
                data: null,
                message: $e->getMessage(),
                status: 422
            );
        }
    }
    public function removeDependency( $id, $dependencyId)
    {
       try{
           $task = $this->taskService->removeDependency($id, $dependencyId);
           return $this->response(
               data: new TaskResource($task),
               message: __('Task dependency removed successfully')
           );
       }
       catch (\Exception $e){
           return $this->response(
               data: null,
               message: $e->getMessage(),
               status: 422
           );
       }
    }
}
