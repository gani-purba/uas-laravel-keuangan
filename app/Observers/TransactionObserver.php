<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class TransactionObserver
{
    /**
     * Mencatat saat transaksi dibuat
     */
    public function created(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? 1,
            'action' => 'CREATE',
            'description' => "Menambah transaksi baru senilai Rp " . number_format($transaction->amount),
        ]);
    }

    /**
     * Mencatat detail perubahan (Syarat Upgrade Log)
     */
    public function updated(Transaction $transaction): void
    {
        // Cek jika yang berubah adalah nominal (amount)
        if ($transaction->isDirty('amount')) {
            $oldAmount = $transaction->getOriginal('amount');
            $newAmount = $transaction->amount;

            ActivityLog::create([
                'user_id' => Auth::id() ?? 1,
                'action' => 'UPDATE',
                'description' => "Mengubah nominal dari Rp " . number_format($oldAmount) . " menjadi Rp " . number_format($newAmount),
            ]);
        } else {
            ActivityLog::create([
                'user_id' => Auth::id() ?? 1,
                'action' => 'UPDATE',
                'description' => "Memperbarui info transaksi ID: " . $transaction->id,
            ]);
        }
    }

    /**
     * Mencatat saat transaksi dihapus
     */
    public function deleted(Transaction $transaction): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? 1,
            'action' => 'DELETE',
            'description' => "Menghapus transaksi ID: " . $transaction->id . " senilai Rp " . number_format($transaction->amount),
        ]);
    }
}