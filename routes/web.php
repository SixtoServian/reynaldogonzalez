<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminPasswordController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/club', [ClubController::class, 'index'])->name('club.index');

Route::get('/logincampus', [AdminLoginController::class, 'create'])->name('login');
Route::post('/logincampus', [AdminLoginController::class, 'store'])
    ->middleware('throttle:admin-login');
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin.active', 'admin.password'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('/password', [AdminPasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [AdminPasswordController::class, 'update'])->name('password.update');
    });
