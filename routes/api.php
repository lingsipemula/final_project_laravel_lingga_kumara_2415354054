<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| Product API Routes
|--------------------------------------------------------------------------
*/
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']); // Bagian B [cite: 363]
Route::get('/products/filter-stock', [ProductController::class, 'filterStock']); // Studi Kasus 1 [cite: 393]
Route::get('/products/stock-pas', [ProductController::class, 'StockPas']);
Route::get('/products/max-price', [ProductController::class, 'maxPrice']); // Tugas Tambahan 1 [cite: 430]
Route::get('/products/min-stock', [ProductController::class, 'minStock']); // Tugas Tambahan 2 [cite: 434]
Route::get('/products/category/{category}', [ProductController::class, 'categoryFilter']); // Studi Kasus 5 [cite: 420]
Route::get('/products/{id}', [ProductController::class, 'show']); // Bagian A (Dinamis ditaruh paling bawah) [cite: 312]

/*
|--------------------------------------------------------------------------
| Customer API Routes
|--------------------------------------------------------------------------
*/

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/search', [CustomerController::class, 'search']);
Route::get('/customers/name/{name}', [CustomerController::class, 'getByName']);
Route::get('/customers/city/{city}', [CustomerController::class, 'getByCity']);

/*
|--------------------------------------------------------------------------
| Transaction & Report API Routes
|--------------------------------------------------------------------------
*/
Route::get('/transactions', [TransactionController::class, 'index']);
Route::get('/transactions/summary', [TransactionController::class, 'summary']); // Studi Kasus 3 [cite: 405]
Route::get('/transactions/customer/{name}', [TransactionController::class, 'getByCustomer']); // Tugas Tambahan 4 [cite: 442]
Route::get('/report/{year}/{month}', [TransactionController::class, 'report']); // Studi Kasus 4 [cite: 413]