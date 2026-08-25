<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Modules\Accounting\SubsidiaryController;
use App\Http\Controllers\Api\V1\Modules\Accounting\TransactionController;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // 1. Authentication Routes (Public)
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
    });

    // 2. Protected Module Routes (Require JWT Token)
    Route::middleware('auth:api')->group(function () {
        
        // Logout
        Route::post('auth/logout', [AuthController::class, 'logout']);

        // --- ACCOUNTING MODULE ---
        Route::prefix('accounting')->group(function () {
            
            // Subsidiary Accounts (Banks, Cash, Staff, etc.)
            Route::get('/subsidiaries', [SubsidiaryController::class, 'index']);
            Route::post('/subsidiaries', [SubsidiaryController::class, 'store']);
            
            // Transaction Vouchers (The Journal Entries)
            Route::get('/transactions', [TransactionController::class, 'index']);
            Route::post('/transactions', [TransactionController::class, 'store']);
            Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
            
        });

        // Future modules (Inventory, Loan) will be added here
        // Route::prefix('inventory')->group(function () { ... });
    });
});