<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/transactions', [StockTransactionController::class, 'index'])
        ->name('transactions.index');
    Route::get('/transactions/create', [StockTransactionController::class, 'create'])
        ->name('transactions.create');
    Route::post('/transactions', [StockTransactionController::class, 'store'])
        ->name('transactions.store');
    Route::get('/transactions/{transaction}', [StockTransactionController::class, 'show'])
        ->name('transactions.show');
    Route::patch('/transactions/{transaction}/cancel', [StockTransactionController::class, 'cancel'])
        ->name('transactions.cancel');

    Route::get('/reports/stock', [ReportController::class, 'stock'])
        ->name('reports.stock');

    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::resource('suppliers', SupplierController::class)
            ->except(['show']);

        Route::resource('items', ItemController::class)
            ->except(['show']);
    });
});