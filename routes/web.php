<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:super_admin')->prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/invite', [ClientController::class, 'create'])->name('create');
        Route::post('/invite', [ClientController::class, 'store'])->name('store');
    });

    Route::middleware('role:admin')->prefix('team')->name('team.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/invite', [TeamController::class, 'create'])->name('create');
        Route::post('/invite', [TeamController::class, 'store'])->name('store');
    });

    Route::middleware('role:admin,member,sales,manager')->prefix('short-urls')->name('short-urls.')->group(function () {
        Route::get('/', [ShortUrlController::class, 'index'])->name('index');
        Route::get('/create', [ShortUrlController::class, 'create'])->name('create');
        Route::post('/', [ShortUrlController::class, 'store'])->name('store');
    });

    Route::get('/s/{code}', [ShortUrlController::class, 'redirect'])
        ->name('short-urls.redirect');
});
