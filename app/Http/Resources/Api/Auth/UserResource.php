<?php

namespace App\Http\Resources\Api\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            $this->mergeWhen($this->access_token != null, [
                'access_token' => $this->access_token ?? '',
            ]),
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email ,
            'phone' => $this?->phone,
            'type' => $this->type,
        ];
    }
}
