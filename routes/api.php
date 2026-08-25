<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Modules\Accounting\TransactionController;
use App\Http\Controllers\Api\V1\Modules\Accounting\SubsidiaryController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    
    // Public Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    });

    // Protected Accounting Routes
    Route::middleware('auth:api')->group(function () {
        Route::prefix('accounting')->group(function () {
            	// Subsidiaries
            	Route::get('/subsidiaries', [SubsidiaryController::class, 'index']);
            	Route::post('/subsidiaries', [SubsidiaryController::class, 'store']);
            Route::get('/transactions', [TransactionController::class, 'index']);
            Route::post('/transactions', [TransactionController::class, 'store']);
            Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
        });
    });
});
