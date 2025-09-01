<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
{
    // Validate the request
    $validator = \Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed'
    ]);

    if ($validator->fails()) {
        // Return the first validation error as a single message
        return response()->json([
            'error' => $validator->errors()->first()
        ], 422);
    }

    // Create user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => \Hash::make($request->password),
         'role' => 'user'  
    ]);

    // Generate token
    $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);

    return response()->json([
        'user' => $user,
        'token' => $token
    ], 201);
}

   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!$token = auth()->attempt($credentials)) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $user = auth()->user();

    return response()->json([
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,  
        ]
    ]);
}

    public function logout()
    {
        Auth::logout();
        return response()->json(['message'=>'Logged out successfully']);
    }

    public function profile()
    {
        return response()->json(Auth::user());
    }
}
