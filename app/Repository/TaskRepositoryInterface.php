<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaskRepositoryInterface extends RepositoryInterface
{

    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function getTaskWithDetails(int $taskId): Task;
    public function addDependency(int $taskId, int $dependsOnTaskId): void;
    public function removeDependency(int $taskId, int $dependsOnTaskId): void;
    public function wouldCreateCircularDependency(int $taskId, int $dependsOnTaskId): bool;
    public function checkIfDependencyExists(int $taskId, int $dependsOnTaskId): bool;
}
