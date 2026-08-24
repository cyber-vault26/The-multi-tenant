<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public route for new organizations to sign up
    Route::post('/register-organization', [AuthController::class, 'registerOrganization']);
    
    // Other Auth routes (Login, etc)
    Route::post('/login', [AuthController::class, 'login']);
});
