<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/club', [ClubController::class, 'index'])->name('club.index');
