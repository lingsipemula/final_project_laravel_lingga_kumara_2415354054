<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Tambahan Praktikum 2.2
Route::get('/dashboard', [DashboardController::class, 'index']);