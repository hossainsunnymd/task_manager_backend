<?php

namespace App\Http\Controllers\FrontEnd;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    //user profile
    public function profile(Request $request):JsonResponse{
        try{
            return $this->successResponse(new UserResource($request->user()), 'User profile');
        }catch(Exception $e){
            Log::error('Profile Error: ' . $e->getMessage());
            return $this->errorResponse(null,$e->getMessage());
        }
    }

    //user profile update
    public function update(ProfileUpdateRequest $request):JsonResponse{
        try{
            $request->user()->update($request->validated());
            return $this->successResponse(new UserResource($request->user()), 'User profile updated successfully');
        }catch(Exception $e){
            Log::error('Profile Error: ' . $e->getMessage());
            return $this->errorResponse(null,$e->getMessage());
        }
    }
}
