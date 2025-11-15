<?php

namespace App\Http\Controllers\BackEnd;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    //list user
    public function index(Request $request)
    {
        try {
            $perPage=min(100,(int) $request->get('perPage',20));
            $users=User::paginate($perPage);
            return $this->successResponse(UserResource::collection($users),'User list');
        } catch (Exception $e) {
            Log::error('User List Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }
}
