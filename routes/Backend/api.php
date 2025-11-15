<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackEnd\TaskController;
use App\Http\Controllers\BackEnd\UserController;
use App\Http\Controllers\BackEnd\GroupController;
use App\Http\Controllers\BackEnd\GroupUserController;
use App\Http\Controllers\BackEnd\TaskAssignController;




Route::group(['prefix' => 'admin', 'middleware' => 'auth:sanctum'], function () {


    //users
    Route::get('/users', [UserController::class, 'index']);

    //tasks
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/task',[ TaskController::class, 'store']);
    Route::get('/task/{task}',[ TaskController::class, 'edit']);
    Route::put('/task/{task}',[ TaskController::class, 'update']);
    Route::delete('/task/{task}',[ TaskController::class, 'destroy']);

    //groups
    Route::get('/groups', [GroupController::class, 'index']);
    Route::post('/group',[ GroupController::class, 'store']);
    Route::get('/group/{group}',[ GroupController::class, 'edit']);
    Route::put('/group/{group}',[ GroupController::class, 'update']);
    Route::delete('/group/{group}',[ GroupController::class, 'destroy']);

    //groups users
    Route::get('/group/{group}/users', [GroupUserController::class, 'index']);
    Route::post('/group/{group}/users',[ GroupUserController::class, 'store']);
    Route::delete('/group/{group}/user/{user}',[ GroupUserController::class, 'destroy']);

    //task assign
    Route::post('/task/assign', [TaskAssignController::class, 'store']);

});
