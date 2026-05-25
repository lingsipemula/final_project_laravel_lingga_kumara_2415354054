<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriptionController;

/*
|--------------------------------------------------------------------------
| Web Routes - ERP Sistem Manual Full
|--------------------------------------------------------------------------
*/

// Halaman Utama otomatis redirect ke halaman customer
Route::get('/', function () {
    return redirect()->route('customers.index');
});

// =========================================================================
// ROUTE LENGKAP: CUSTOMERS (Aksi Dropdown Cepat & Form Modal)
// =========================================================================
// 1. Tampilan utama tabel customer
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

// 2. Proses simpan data customer baru dari modal Add
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');

// 3. Ambil data buat edit (kalau kamu butuh return JSON/view terpisah)
Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');

// 4. Proses UPDATE (Dipakai tombol Active/Deactivate di dropdown DAN tombol Save Changes di modal Edit)
Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');

// 5. Proses HAPUS data customer (Dipakai tombol Delete di dropdown)
Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');


// =========================================================================
// ROUTE LENGKAP: SERVICES (Aksi Dropdown Cepat & Form Modal)
// =========================================================================
// 1. Tampilan utama tabel services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

// 2. Proses simpan data service baru dari modal Add
Route::post('/services', [ServiceController::class, 'store'])->name('services.store');

// 3. Ambil data buat edit service
Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');

// 4. Proses UPDATE (Dipakai tombol Active/Deactivate di dropdown DAN tombol Save Changes di modal Edit)
Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');

// 5. Proses HAPUS data service (Dipakai tombol Delete di dropdown)
Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');


// =========================================================================
// ROUTE LENGKAP: SUBSCRIPTIONS (Aksi Dropdown Cepat Status & Form Modal)
// =========================================================================
// 1. Tampilan utama tabel subscriptions
Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');

// 2. Proses simpan data subscription baru dari modal Add
Route::post('/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');

// 3. Ambil data buat edit subscription
Route::get('/subscriptions/{id}/edit', [SubscriptionController::class, 'edit'])->name('subscriptions.edit');

// 4. Proses UPDATE (Dipakai loop ganti status Trial/Active/Isolir/Dismantle di dropdown DAN form edit)
Route::put('/subscriptions/{id}', [SubscriptionController::class, 'update'])->name('subscriptions.update');

// 5. Proses HAPUS data subscription (Dipakai tombol Delete di dropdown)
Route::delete('/subscriptions/{id}', [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');