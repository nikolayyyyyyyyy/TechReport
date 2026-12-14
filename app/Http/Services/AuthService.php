<?php

namespace App\Http\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(array $credentials): JsonResponse
    {
        $email = $credentials['email'];
        $password = $credentials['password'];

        if (User::where('email', $email)->exists() && Hash::check($password, User::where('email', $email)->first()?->password)) {

            $token = User::where('email', $email)
                ->first()
                ->createToken('auth_token')
                ->plainTextToken;

            return response()->json(
                [
                    'message' => 'Login successful',
                    'token' => $token
                ],
                200
            );
        }

        return response()->json(
            ['message' => 'Invalid credentials'],
            401
        );
    }

    public function logout(): JsonResponse
    {
        auth()->user()?->tokens()->delete();

        return response()->json(
            ['message' => 'Logout successful'],
            200
        );
    }
}