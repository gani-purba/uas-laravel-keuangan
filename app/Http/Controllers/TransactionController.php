<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi (Pilar Visualization)
     */
    public function index()
    {
        // Mengambil semua transaksi beserta kategorinya
        $transactions = Transaction::with('category')->latest()->get();
        $categories = Category::all();
        
        // Memanggil logika matematika untuk saldo (Pilar Complex Logic)
        $currentBalance = Transaction::calculateBalance(); 

        return view('transactions.index', compact('transactions', 'categories', 'currentBalance'));
    }

    /**
     * Menyimpan transaksi baru (Pilar Security & Complex Logic)
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'amount'           => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
        ]);

        $category = Category::find($request->category_id);

        // Validasi Saldo: Pengeluaran tidak boleh > Saldo (Contoh 1 UAS)
        if ($category->type === 'expense') {
            $availableBalance = Transaction::calculateBalance();
            if ($request->amount > $availableBalance) {
                return back()->with('error', 'Transaksi Ditolak! Saldo tidak mencukupi.');
            }
        }

        Transaction::create([
            'user_id'          => Auth::id() ?? 1, 
            'category_id'      => $request->category_id,
            'amount'           => $request->amount,
            'transaction_date' => $request->transaction_date,
            'description'      => $request->description,
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan!');
    }

    /**
     * Menghapus transaksi (Pilar Security: Role Admin Only)
     */
    public function destroy($id)
    {
        // Cek apakah user yang login adalah admin
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menghapus data.');
        }

        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}