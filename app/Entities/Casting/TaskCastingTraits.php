<?php

namespace App\Entities\Casting;

use App\Enum\TaskStatusEnum;

trait TaskCastingTraits
{
    public function allDependenciesCompleted(): bool
    {
        return $this->dependencies()
            ->where('status', '!=', TaskStatusEnum::COMPLETED)
            ->doesntExist();
    }
}
