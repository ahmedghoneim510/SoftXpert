<?php

namespace App\Models;

use App\Entities\Casting\TaskCastingTraits;
use App\Entities\Relations\TaskRelations;
use App\Entities\Scopes\TaskScopes;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use ModelTrait,
        TaskRelations,
        TaskScopes,
        TaskCastingTraits;

    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public static function booted(){
        static::creating(function (Task $task) {
            $task->created_by = auth()->id();
        });
    }
}
