<?php

use Illuminate\Support\Facades\Route;

// Redirect the base URL to login
Route::get('/', function () {
    return redirect('/ui/login');
});

// UI Routes Group
Route::prefix('ui')->group(function () {
    
    // This matches: your-domain.com/ui/register
    // It looks for: resources/views/auth/register.blade.php
    Route::view('/register', 'auth.register')->name('ui.register');

    // This matches: your-domain.com/ui/login
    // It looks for: resources/views/auth/login.blade.php
    Route::view('/login', 'auth.login')->name('ui.login');

    // This matches: your-domain.com/ui/accounting
    // It looks for: resources/views/modules/accounting/index.blade.php
    Route::view('/accounting', 'modules.accounting.index')->name('ui.accounting');
    
});