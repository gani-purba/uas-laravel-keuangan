<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use App\Models\Category;

// Endpoint POST untuk mencatat transaksi baru via API
Route::post('/transactions', function (Request $request) {
    
    // 1. Validasi Keamanan Input
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'amount'      => 'required|numeric|min:100', // Minimal input 100 rupiah
        'description' => 'nullable|string',
    ]);

    // 2. Complex Logic: Cek Saldo Sebelum Pengeluaran
    $category = Category::find($request->category_id);
    
    if ($category->type === 'expense') {
        $saldoSaatIni = Transaction::calculateBalance(); // Memanggil fungsi dari Model
        if ($request->amount > $saldoSaatIni) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal! Saldo Anda tidak cukup untuk pengeluaran ini.'
            ], 400);
        }
    }

    // 3. Eksekusi Simpan Data
    $transaction = Transaction::create([
        'user_id'          => 1, // Anggap sebagai admin/system
        'category_id'      => $request->category_id,
        'amount'           => $request->amount,
        'transaction_date' => now(),
        'description'      => $request->description ?? 'Input via API',
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Transaksi berhasil dicatat!',
        'data'    => $transaction
    ], 201);
});