<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DiscoverController;
use App\Http\Controllers\Api\V1\FeedController;
use App\Http\Controllers\Api\V1\FollowController;
use App\Http\Controllers\Api\V1\SyncController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('auth/register', [AuthController::class, 'register']);
        Route::post('auth/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('sync', [SyncController::class, 'store']);
        Route::get('discover', [DiscoverController::class, 'index']);
        Route::get('users/{user:username}', [UserController::class, 'show']);
        Route::post('follow/{user:username}', [FollowController::class, 'store']);
        Route::delete('follow/{user:username}', [FollowController::class, 'destroy']);
        Route::get('feed', [FeedController::class, 'index']);
    });
});
