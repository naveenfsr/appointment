<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\Auth\LoginController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\StoreController;

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('superadmin.login');
    
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
   
    Route::middleware('auth:superadmin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        
        Route::get('/new-store-enquiries', [StoreController::class, 'index'])
            ->name('new-store-enquiries');
        
        Route::get('/all-stores', [StoreController::class, 'allStore'])
            ->name('all-stores');
            
        Route::get('/logout', [LoginController::class, 'logout']);
    });
    
    Route::get('/', function () {
        return view('welcome');
    });
