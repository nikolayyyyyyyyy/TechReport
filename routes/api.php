<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\API\v1\VisitationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::get('/user', fn(Request $request) => $request->user());

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::resource('visitations', VisitationController::class)->only(['index', 'store']);
    });
});