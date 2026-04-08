<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            if (!$user = User::where('email', $request->input('email'))->first()) {
                return validateError(['email' => ['No account found with this email.']], true);
            }

            if (!Hash::check($request->input('password'), $user->password)) {
                return validateError(['password' => ['Invalid password.']], true);
            }

            $user->tokens()->delete();

            return entityResponse([
                'token' => 'Bearer ' . $user->createToken('authToken')->plainTextToken,
                'user'  => $user->only(['id', 'name', 'email']),
            ], 201, 'success', 'Logged in successfully.');

        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    public function logout()
    {
        try {
            auth()->user()->currentAccessToken()->delete();

            return messageResponse('Logged out successfully.');
        } catch (\Exception $e) {
            return serverError($e);
        }
    }
}
