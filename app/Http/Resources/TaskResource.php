<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'created_by' => new UserResource($this->whenLoaded('createdBy')),
            'task_assigns' => TaskAssignResource::collection($this->whenLoaded('taskAssigns'))
        ];
    }
}
