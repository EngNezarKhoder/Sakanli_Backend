<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckUserRequest;
use App\Http\Requests\ResendCodeRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\VerifyCodeRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function register(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_verified'] = false;
        $data['verification_code'] = (string) rand(10000, 99999);

        $user = User::create($data);

        $user->profile()->create([
            'image' => null,
        ]);

        Mail::to($user->email)->send(
            new VerificationCodeMail($data['verification_code'])
        );

        return response()->json([
            'status' => 'done',
            'message' => 'verification code sent',
            'email' => $user->email,
            'code' => $data['verification_code']
        ]);
    }

    public function login(CheckUserRequest $request)
    {
        $credentials = $request->validated();
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials'
            ], 401);
        }
        $user = User::where('email', $credentials['email'])->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'done',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 'done',
        ]);
    }

    public function verifyCode(VerifyCodeRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return response()->json([
                'status' => 'failed',
                'message' => 'User not found'
            ], 404);
        }
        if ($user->verification_code != $data['verification_code']) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid code'
            ], 400);
        }
        $user->is_verified = true;
        $user->verification_code = null;
        $user->save();
        return response()->json([
            'status' => 'done',
            'message' => 'Account verified successfully'
        ]);
    }

    public function resendCode(ResendCodeRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }
        $otp = rand(10000, 99999);
        $user->verification_code = $otp;
        $user->save();
        Mail::to($user->email)->send(
            new VerificationCodeMail($otp)
        );
        return response()->json([
            'status' => 'done',
            'message' => 'Code resent successfully'
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return response()->json([
                'status' => 'failed',
                'message' => 'User not found'
            ]);
        }
        $user->password = Hash::make($data['password']);
        $user->save();
        return response()->json([
            'status' => 'done',
            'message' => 'Password reset successfully'
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            $user->load(['profile', 'properties.photos']);
            if ($user->profile && $user->profile->image) {
                Storage::disk('public')->delete($user->profile->image);
            }
            foreach ($user->properties as $property) {
                foreach ($property->photos as $photo) {
                    Storage::disk('public')->delete($photo->path);
                }
            }
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'تم حذف الحساب وجميع البيانات المرتبطة به بنجاح',
        ]);
    }
}
