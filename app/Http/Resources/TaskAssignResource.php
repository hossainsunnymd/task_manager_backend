<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskAssignResource extends JsonResource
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
            'task' => $this->whenLoaded('task', fn() => new TaskResource($this->task), $this->task_id),
            'assignee' => $this->when(true, function () {
                if ($this->assignee_type === 'user' && $this->whenLoaded('assignee')) {
                    return new UserResource($this->assignee);
                } elseif ($this->assignee_type === 'group' && $this->whenLoaded('assignee')) {
                    return new GroupResource($this->assignee);
                }
                return $this->assignee_id;
            }),

            'assignee_type' => $this->assignee_type,
            'assigned_by' => $this->whenLoaded('assignedBy', fn() => new UserResource($this->assignedBy), $this->assigned_by),
        ];

    }
}
