<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', \App\Http\Controllers\Api\User\LoginController::class);

    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('rooms')->group(function () {
            Route::get('search', \App\Http\Controllers\Api\Room\SearchController::class);
        });

        // Route::prefix('admin')
        // Route::prefix('user')
    });
});
