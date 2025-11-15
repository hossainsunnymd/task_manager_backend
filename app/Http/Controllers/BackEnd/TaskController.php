<?php

namespace App\Http\Controllers\BackEnd;

use Exception;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    //task list
    public function index(Request $request)
    {
        try{
        $perPage=min(100,(int) $request->get('perPage',20));

        $query=Task::query();

        $tasks=$query->with('createdBy','taskAssigns.assignedBy')->paginate($perPage);

        return $this->successResponse(TaskResource::collection($tasks),'Task list');
        }catch(Exception $e){
            Log::error('Task List Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //store task
    public function store(TaskStoreRequest $request)
    {
        try{
            $task=Task::create([
                'title'=>$request->title,
                'created_by'=>$request->user()->id
            ]);

            return $this->successResponse(new TaskResource($task),'Task created');
        }catch(Exception $e){
            Log::error('Task Store Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //view task
    public function edit(Task $task){
        try{
            return $this->successResponse(new TaskResource($task),'Task edit');
        }catch(Exception $e){
            Log::error('Task Edit Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //update task
    public function update(TaskStoreRequest $request,Task $task){
        try{
            $task->update([
                'title'=>$request->title,
            ]);
            return $this->successResponse(new TaskResource($task),'Task updated');
        }catch(Exception $e){
            Log::error('Task Update Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //delete task
    public function destroy(Task $task){
        try{
            $task->delete();
            return $this->successResponse(null,'Task deleted');
        }catch(Exception $e){
            Log::error('Task Delete Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }
}
