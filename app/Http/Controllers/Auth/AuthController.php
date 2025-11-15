<?php

namespace App\Http\Controllers\Auth;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    //register
    public function register(RegisterRequest $request):JsonResponse{

        try{
            $user=User::create($request->validated());
            return $this->successResponse(new UserResource($user), 'User created successfully', 201);
        }catch(Exception $e){
            Log::error('Registration Error: ' . $e->getMessage());
            return $this->errorResponse(null,$e->getMessage());
        }
    }

    //login
    public function login(LoginRequest $request):JsonResponse{

        try{
            $user=User::whereEmail($request->email)->first();
            if(!Hash::check($request->password, $user->password)){
                return $this->errorResponse('invalid credentials', 401);
            }
            $token=$user->createToken('token')->plainTextToken;
            $data=[
                'user'=>new UserResource($user),
                'token'=>$token
            ];
            return $this->successResponse($data, 'Successfully logged in', 200);
        }catch(Exception $e){
            Log::error('Login Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }

    //logout
    public function logout(Request $request):JsonResponse{

        try{
            $request->user()->tokens()->delete();
            return $this->successResponse(null, 'Successfully logged out', 200);
        }catch(Exception $e){
            Log::error('Logout Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }


}
