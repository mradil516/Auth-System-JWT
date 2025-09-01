<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\User;

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (user)
Route::middleware('auth:api')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Admin-only route
Route::middleware(['auth:api', 'role:admin'])->get('/admin-dashboard', function() {
    $users = User::all(); // fetch all users
    return response()->json([
        'message' => 'Welcome Admin',
        'users' => $users
    ]);
});
