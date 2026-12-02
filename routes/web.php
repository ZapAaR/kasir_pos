<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth', 'role:admin,kasir')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('auth', 'role:admin')->group(function () {
    Route::resource('category', CategoryController::class)->only('index', 'store', 'update', 'show');
    Route::patch('product/{product}/status', [ProductController::class, 'updateStatus'])->name('product.status');
    Route::resource('product', ProductController::class)->only('index', 'store', 'update', 'show', 'destroy');
});

Route::middleware('auth', 'role:kasir')->group(function () {

});
