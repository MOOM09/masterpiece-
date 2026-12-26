<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|regex:/^\+[1-9][0-9]{1,14}$/|unique:users,phone',
            'country' => 'required|string|size:2|regex:/^[A-Z]{2}$/',
            'password' => 'required|string|min:8|confirmed',
            'preferred_language' => 'sometimes|required|in:en,ar,fr',
        ]);

        $user = User::create($data);

        return response()->json([
            'message' => 'User registered successfully. Please verify your email and phone.',
            'user' => $user,
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account is disabled.',
            ], 403);
        }

        if (! $user->email_verified_at || ! $user->phone_verified_at) {
            return response()->json([
                'message' => 'Please verify your email and phone.',
            ], 403);
        }

        $token = $user->createToken(
            'visit-jordan',
            ['*'],
            now()->addDays(7)
        )->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    // Logout
    public function logout(Request $request)
    {
        $token = $request->user()?->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return response()->json([
                'message' => 'API token required.',
            ], 401);
        }

        $token->delete();

        return response()->json([
            'message' => 'Logout successful.',
        ], 200);
    }
}
