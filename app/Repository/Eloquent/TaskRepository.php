<?php

declare(strict_types=1);

namespace App\Repository\Eloquent;

use App\Models\Task;
use App\Models\TaskDependency;
use App\Repository\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskRepository extends Repository implements TaskRepositoryInterface
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    /**
     * Get filtered and paginated tasks.
     */
    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with(['assignee:id,name,email', 'creator:id,name,email'])
            ->status($filters['status'] ?? null)
            ->assignedTo($filters['assigned_to'] ?? null)
            ->dueDateFrom($filters['due_date_from'] ?? null)
            ->dueDateTo($filters['due_date_to'] ?? null)
            ->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getTaskWithDetails(int $taskId): Task
    {
        return $this->model->with(['assignee', 'creator', 'dependencies', 'dependents',])->findOrFail($taskId);
    }

    public function addDependency(int $taskId, int $dependsOnTaskId): void
    {
        TaskDependency::create([
            'task_id' => $taskId,
            'depends_on_task_id' => $dependsOnTaskId,
        ]);
    }

    /**
     * Remove a dependency from a task.
     */
    public function removeDependency(int $taskId, int $dependsOnTaskId): void
    {
        TaskDependency::where('task_id', $taskId)
            ->where('depends_on_task_id', $dependsOnTaskId)
            ->delete();
    }

    public function wouldCreateCircularDependency(int $taskId, int $dependsOnTaskId): bool
    {
        if ($taskId === $dependsOnTaskId) {
            return true;
        }

        $visited = [];
        $queue = [$dependsOnTaskId];

        while (!empty($queue)) {
            $current = array_shift($queue);
            if ($current === $taskId) {
                return true;
            }
            if (in_array($current, $visited)) {
                continue;
            }
            $visited[] = $current;
            $dependencyIds = TaskDependency::where('task_id', $current)->pluck('depends_on_task_id')->toArray();

            foreach ($dependencyIds as $depId) {
                if (!in_array($depId, $visited)) {
                    $queue[] = $depId;
                }
            }
        }

        return false;
    }

    public function checkIfDependencyExists(int $taskId, int $dependsOnTaskId): bool
    {
        return TaskDependency::where('task_id', $taskId)
            ->where('depends_on_task_id', $dependsOnTaskId)
            ->exists();
    }
}
