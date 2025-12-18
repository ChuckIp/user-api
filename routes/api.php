<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Middleware\ApiToken;

// Middleware for API routes
Route::middleware(ApiToken::class)->group(function () {
    // Users endpoints
    Route::group(['prefix' => 'users'], function() {
        Route::get('/', [UserApiController::class, 'index']);
        Route::post('/', [UserApiController::class, 'store']);
        Route::get('/{id}', [UserApiController::class, 'show']);
        Route::patch('/{id}', [UserApiController::class, 'update']);
        Route::delete('/{id}', [UserApiController::class, 'destroy']);
    });
});


