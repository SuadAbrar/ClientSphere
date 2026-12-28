<?php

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
