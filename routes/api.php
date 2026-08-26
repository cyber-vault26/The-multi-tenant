<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Modules\Accounting\TransactionController;
use App\Http\Controllers\Api\V1\Modules\Accounting\SubsidiaryController;
use App\Http\Controllers\Api\V1\Modules\Accounting\LedgerController;
use App\Http\Controllers\Api\V1\Modules\Accounting\AccountingMasterController;
use App\Http\Controllers\Api\V1\Modules\Accounting\AccountingSubmainController;

Route::prefix('v1')->group(function () {
    
    // Public Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    });

    // Protected Accounting Routes (Require JWT Token)
    Route::middleware('auth:api')->group(function () {
	    Route::post('/auth/register-staff', [AuthController::class, 'registerStaff']);
        
        Route::prefix('accounting')->group(function () {
            
            // 1. Accounting Masters (Assets, Liabilities, etc.)
            Route::get('/masters', [AccountingMasterController::class, 'index']);
            Route::post('/masters', [AccountingMasterController::class, 'store']);
            // 2. Accounting Submains (Current Assets, etc.)
            Route::get('/submains', [AccountingSubmainController::class, 'index']);
            Route::post('/submains', [AccountingSubmainController::class, 'store']);

            // 3. Ledgers (The route you were missing)
            Route::get('/ledgers', [LedgerController::class, 'index']);
            Route::post('/ledgers', [LedgerController::class, 'store']);

            // 4. Subsidiaries (Actual Accounts: CRDB Bank, Cash Box)
            Route::get('/subsidiaries', [SubsidiaryController::class, 'index']);
            Route::post('/subsidiaries', [SubsidiaryController::class, 'store']);

            // 5. Transactions (Double-Entry Vouchers)
            Route::get('/transactions', [TransactionController::class, 'index']);
            Route::post('/transactions', [TransactionController::class, 'store']);
            Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
            
        });
    });
});
