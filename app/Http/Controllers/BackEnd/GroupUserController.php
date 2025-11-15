<?php

namespace App\Http\Controllers\BackEnd;

use Exception;
use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\GroupUserResource;
use App\Http\Requests\GroupUserStoreRequest;

class GroupUserController extends Controller
{
    //list group user
    public function index(Request $request, Group $group)
    {
        try {
            return $this->successResponse(new GroupUserResource($group->load('users')), 'Group user list');
        } catch (Exception $e) {
            Log::error('Group User List Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //store group user
    public function store(GroupUserStoreRequest $request, Group $group)
    {
        try {
            $group->users()->syncWithoutDetaching($request->user_ids ?? []);

            $group->load('users');

            return $this->successResponse(
                new GroupUserResource($group),
                'Group users created successfully'
            );
        } catch (Exception $e) {
            Log::error('Group User Store Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //destroy group user
    public function destroy(Group $group,User $user){
        try{
            $group->users()->detach($user->id);
            return $this->successResponse(null,'Group user deleted');
        }catch(Exception $e){
            Log::error('Group User Delete Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

}
