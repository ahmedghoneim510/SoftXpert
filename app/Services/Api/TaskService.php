<?php

declare(strict_types=1);

namespace App\Services\Api;

use App\Enum\TaskStatusEnum;
use App\Enum\UsersTypesEnum;
use App\Exceptions\BaseException;
use App\Models\Task;
use App\Repository\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(protected TaskRepositoryInterface $taskRepository) {}

    public function listTasks(array $filters, int $perPage = 15)
    {
        $user = auth()->user();
        if ($user->type === UsersTypesEnum::USER) {
            $filters['assigned_to'] = $user->id;
        }

        return $this->taskRepository->getFilteredTasks($filters, $perPage);
    }

    /**
     * Create a new task.
     */
    public function createTask(array $data): Task
    {

        $task = $this->taskRepository->create($data);
        return $this->taskRepository->getTaskWithDetails($task->id);
    }

    public function getTaskDetails(int $taskId): Task
    {
        return $this->taskRepository->getTaskWithDetails($taskId);
    }

    public function updateTask(int $taskId, array $data): Task
    {
        $this->taskRepository->update($taskId, $data);

        return $this->taskRepository->getTaskWithDetails($taskId);
    }


    public function updateTaskStatus(int $taskId, string $status): Task
    {
        $task = $this->taskRepository->findOrFail($taskId);

        if ($status === TaskStatusEnum::COMPLETED && !$task->allDependenciesCompleted()) {
            throw new BaseException(__('Cannot complete this task. All dependency tasks must be completed first.'), 422);
        }

        $this->taskRepository->update($taskId, ['status' => $status]);

        return $this->taskRepository->getTaskWithDetails($taskId);
    }

    /**
     * Add a dependency to a task.
     * @throws BaseException
     */
    public function addDependency(int $taskId, int $dependsOnTaskId): Task
    {
        $this->taskRepository->findOrFail($dependsOnTaskId);
        $task = $this->taskRepository->findOrFail($taskId);
        if ($this->taskRepository->wouldCreateCircularDependency($taskId, $dependsOnTaskId)) {
            throw new BaseException(__('Cannot add this dependency. It would create a circular dependency.'), 422);
        }
        $this->taskRepository->addDependency($taskId, $dependsOnTaskId);
        return $this->taskRepository->getTaskWithDetails($taskId);
    }

    /**
     * Remove a dependency from a task.
     */
    public function removeDependency(int $taskId, int $dependsOnTaskId): Task
    {
        // check if the dependency exists
        if(!$this->taskRepository->checkIfDependencyExists($taskId, $dependsOnTaskId)) {
            throw new BaseException(__('Dependency does not exist.'), 422);
        }
        $this->taskRepository->removeDependency($taskId, $dependsOnTaskId);

        return $this->taskRepository->getTaskWithDetails($taskId);
    }
}
