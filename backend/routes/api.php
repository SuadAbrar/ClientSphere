<?php

use App\Http\Controllers\AuditLogs\AuditLogController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Settings\CompanySettingController;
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

Route::middleware(['auth:sanctum', 'account.active'])->prefix('company-settings')->group(function () {
    Route::get('/', [CompanySettingController::class, 'show'])
        ->middleware('permission:settings.view');
    Route::put('/', [CompanySettingController::class, 'update'])
        ->middleware('permission:settings.update');
    Route::post('/logo', [CompanySettingController::class, 'uploadLogo'])
        ->middleware('permission:settings.update');
    Route::delete('/logo', [CompanySettingController::class, 'deleteLogo'])
        ->middleware('permission:settings.update');
});

Route::middleware(['auth:sanctum', 'account.active'])->prefix('audit-logs')->group(function () {
    Route::get('/', [AuditLogController::class, 'index'])
        ->middleware('permission:audit-logs.view');
    Route::get('/{auditLog}', [AuditLogController::class, 'show'])
        ->middleware('permission:audit-logs.view');
});
