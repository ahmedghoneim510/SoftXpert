<?php

namespace App\Http\Resources\Api\Task;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskShortResource extends JsonResource
{
    /**
     * Transform the resource into an array (compact representation for dependencies).
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'title'    => $this->title,
            'status'   => $this->status,
            'due_date' => $this->due_date?->format('Y-m-d H:i:s'),
        ];
    }
}
