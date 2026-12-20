<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\CityController;
use App\Http\Controllers\Api\v1\ConditionController;
use App\Http\Controllers\Api\v1\PlaceController;
use App\Http\Controllers\Api\v1\VisitationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/places', [PlaceController::class, 'index']);

        Route::get('/conditions', [ConditionController::class, 'index']);

        Route::get('/cities', [CityController::class, 'index']);

        Route::apiResource('visitations', VisitationController::class)
            ->only(['index', 'store']);
    });
});