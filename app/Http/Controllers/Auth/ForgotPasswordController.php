<?php

namespace App\Http\Controllers\Auth;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PasswordResetOtp;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Auth\Notifications\ResetPassword;

class ForgotPasswordController extends Controller
{
    //send otp
    public function sendOtp(SendOtpRequest $request)
    {

        try {
            $otp = rand(100000, 999999);

            PasswordResetOtp::updateOrCreate(
                [
                    'email' => $request->email
                ],
                [
                    'otp' => $otp,
                    'expires_at' => now()->addMinutes(5)
                ]
            );

            return $this->successResponse(null, '6 digit OTP sent successfully');
        } catch (Exception $e) {
            Log::error('Forgot Password Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage(), 422);
        }

    }

    //verify otp
    public function verifyOtp(VerifyOtpRequest $request)
    {
        try {
            $record = PasswordResetOtp::where('email', $request->email)->where('otp', $request->otp)->first();

            if (!$record) {
                return $this->errorResponse('Invalid OTP', 422);
            }

            if (Carbon::parse($record->expires_at)->isPast()) {
                return $this->errorResponse('OTP Expired', 422);
            }

            return $this->successResponse(null, 'OTP verified successfully');

        } catch (Exception $e) {
            Log::error('Forgot Password Error: ' . $e->getMessage());
            return $this->errorResponse(null, $e->getMessage());
        }
    }

    //reset password
    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $record = PasswordResetOtp::where('email', $request->email)->where('otp', $request->otp)->first();

            if (!$record) {
                return $this->errorResponse('Invalid OTP', 422);
            }

            if (Carbon::parse($record->expires_at)->isPast()) {
                return $this->errorResponse('OTP Expired', 422);
            }

            $user = User::where('email', $request->email)->first();
            $user->password=$request->password;
            $user->save();
            $record->delete();

            return $this->successResponse(null, 'Password reset successfully');
        } catch (Exception $e) {
            Log::error('Forgot Password Error: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage());
        }
    }
}
