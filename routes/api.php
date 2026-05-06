<?php

use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::post('/sanctum/token', function (Request $request) {
    $request->validate([
        'email'       => 'required|email',
        'password'    => 'required',
        'device_name' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    return response()->json([
        'token' => $user->createToken($request->device_name)->plainTextToken,
    ]);
});

Route::post('/users', [UserController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {

    // Authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Posts
    Route::get('/posts',       [PostController::class, 'index']);
    Route::get('/posts/{id}',  [PostController::class, 'show']);
    Route::post('/posts',      [PostController::class, 'store']);

    // Users
    Route::get('/users',       [UserController::class, 'index']);
    Route::get('/users/{id}',  [UserController::class, 'show']);
});
