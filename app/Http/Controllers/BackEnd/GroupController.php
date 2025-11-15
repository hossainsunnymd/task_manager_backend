<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Resources\GroupResource;
use Exception;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\GroupStoreRequest;

class GroupController extends Controller
{
    //group list
    public function index(Request $request){
        try{
            $perPage=min(100,(int) $request->get('perPage',20));
            $query=Group::query();
            $groups=$query->with('createdBy')->latest()->paginate($perPage);

            return $this->successResponse(GroupResource::collection($groups),'Group list');

        }catch(Exception $e){
            Log::error('Group List Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //group store
    public function store(GroupStoreRequest $request){
        try{
            $group=Group::create([
                'name'=>$request->name,
                'created_by'=>$request->user()->id
            ]);
            return $this->successResponse(new GroupResource($group),'Group created');
        }catch(Exception $e){
            Log::error('Group Store Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //view group
    public function edit(Group $group){
        try{
            return $this->successResponse(new GroupResource($group),'Group edit');
        }catch(Exception $e){
            Log::error('Group Edit Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //update group
    public function update(GroupStoreRequest $request,Group $group){
        try{
            $group->update([
                'name'=>$request->name,
            ]);
            return $this->successResponse(new GroupResource($group),'Group updated');
        }catch(Exception $e){
            Log::error('Group Update Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //delete group
    public function destroy(Group $group){
        try{
            $group->delete();
            return $this->successResponse(null,'Group deleted');
        }catch(Exception $e){
            Log::error('Group Delete Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }
}
