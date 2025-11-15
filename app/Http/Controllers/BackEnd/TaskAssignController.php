<?php

namespace App\Http\Controllers\BackEnd;

use Exception;
use App\Models\TaskAssign;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskAssignRequest;
use App\Http\Resources\TaskAssignResource;

class TaskAssignController extends Controller
{
    //assign task
    public function store(TaskAssignRequest $request)
    {
        try {
            $taskAssign = TaskAssign::create([
                'task_id' => $request->task_id,
                'assignee_id' => $request->assignee_id,
                'assigned_by' => $request->user()->id,
                'assignee_type' => $request->assignee_type
            ]);
            return $this->successResponse(new TaskAssignResource($taskAssign), 'Task assigned successfully');
        } catch (Exception $e) {
            Log::error('Task Assign Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }
}
