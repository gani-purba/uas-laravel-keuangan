<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Models\ActivityLog;

// Halaman utama: Bisa diakses semua user yang login
Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');

// Simpan transaksi: Bisa dilakukan oleh semua user (Security: Auth)
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

// PILAR SECURITY: Hanya Admin yang bisa melihat Log Aktivitas
Route::get('/logs', function() {
    return ActivityLog::with('user')->latest()->get();
})->middleware('role:admin');

// PILAR SECURITY: Hanya Admin yang bisa menghapus transaksi
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])
    ->name('transactions.destroy')
    ->middleware('role:admin');