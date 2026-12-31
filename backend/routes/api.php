<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Users\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'ClientSphere API is running',
        'data' => [
            'version' => 'v1',
        ],
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::middleware(['auth:sanctum', 'account.active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::middleware(['auth:sanctum', 'account.active'])->group(function () {
    Route::put('/users/{user}/roles', [UserRoleController::class, 'update'])
        ->middleware('permission:users.assign-role');
});
