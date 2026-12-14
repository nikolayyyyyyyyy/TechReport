<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Services\AuthService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(AuthService $authService)
    {
        // Constructor logic can be added here if needed
    }

    public function login(LoginRequest $request)
    {
        $email = $request->validated('email');
        $password = $request->validated('password');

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

    public function logout()
    {
        auth()->user()?->tokens()->delete();

        return response()->json(
            ['message' => 'Logout successful'],
            200
        );
    }
}