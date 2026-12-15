<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin and staff: create, edit, delete. Registered first so /create is not read as an {id}.
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('items', ItemController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('assets', AssetController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('incidents', IncidentController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('actions', ActionController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('transactions', StockTransactionController::class)->only(['create', 'store', 'destroy']);
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Everyone logged in: read only pages
    Route::resource('items', ItemController::class)->only(['index', 'show']);
    Route::resource('assets', AssetController::class)->only(['index', 'show']);
    Route::resource('incidents', IncidentController::class)->only(['index', 'show']);
    Route::get('/actions', [ActionController::class, 'index'])->name('actions.index');
    Route::get('/transactions', [StockTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');
});
