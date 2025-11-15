<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FrontEnd\ProfileController;
use App\Http\Controllers\Auth\ForgotPasswordController;



Route::group(['prefix' => 'auth'], function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp']);
    Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);


    Route::group(['middleware' => 'auth:sanctum'], function () {
        Route::get('/profile', [ProfileController::class, 'profile']);
        Route::post('/profile/update', [ProfileController::class, 'update']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});
