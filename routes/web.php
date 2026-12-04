<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExpenseController;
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
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::get('/history/export', [SalesController::class, 'export'])->name('history.export');
    Route::get('/history', [SalesController::class, 'index'])->name('history.index');
});

Route::middleware('auth', 'role:admin')->group(function () {
    Route::patch('/history/{sale}/cancel', [SalesController::class, 'cancel'])->name('history.cancel');
    Route::resource('category', CategoryController::class)->only('index', 'store', 'update', 'show');
    Route::patch('product/{product}/status', [ProductController::class, 'updateStatus'])->name('product.status');
    Route::resource('product', ProductController::class)->only('index', 'store', 'update', 'show', 'destroy');
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('stock/{product}/in', [StockController::class, 'stockIn'])->name('stock.stockIn');
    Route::post('stock/{product}/out', [StockController::class, 'stockOut'])->name('stock.stockOut');
    Route::post('stock/{product}/adjust', [StockController::class, 'adjustStock'])->name('stock.adjustStock');
    Route::get('/laporan/penjualan', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/laporan/keuangan', [ReportController::class, 'finance'])->name('reports.finance');
    Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('expense.index');
    Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('expense.store');
    Route::patch('/pengeluaran/{expense}', [ExpenseController::class, 'update'])->name('expense.update');
    Route::delete('/pengeluaran/{expense}', [ExpenseController::class, 'destroy'])->name('expense.destroy');
});

Route::middleware('auth', 'role:kasir')->group(function () {

});
