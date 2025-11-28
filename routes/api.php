<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {
    Route::post('/login', \App\Http\Controllers\Api\User\LoginController::class)->name('login');

    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('rooms')->name('rooms.')->group(function () {
            Route::get('search', \App\Http\Controllers\Api\Room\SearchController::class)->name('search');
        });

        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::post('', \App\Http\Controllers\Api\Booking\CreateController::class)->name('store');
            Route::put('{id}', \App\Http\Controllers\Api\Booking\ConfirmController::class)->name('confirm');
            Route::delete('{id}', \App\Http\Controllers\Api\Booking\DestroyController::class)->name('destroy');
        });

        // Route::prefix('admin')
        // Route::prefix('user')
    });
});
