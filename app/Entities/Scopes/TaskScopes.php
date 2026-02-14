<?php

namespace App\Entities\Scopes;

trait TaskScopes
{
    use BaseScopes;

    public array $filters = [
        'status',
        'assigned_to',
    ];

    public function scopeStatus($query, $value)
    {
        return $value ? $query->where('status', $value) : $query;
    }

    public function scopeAssignedTo($query, $value)
    {
        return $value ? $query->where('assigned_to', $value) : $query;
    }

    public function scopeDueDateFrom($query, $value)
    {
        return $value ? $query->where('due_date', '>=', $value) : $query;
    }

    public function scopeDueDateTo($query, $value)
    {
        return $value ? $query->where('due_date', '<=', $value) : $query;
    }
}
