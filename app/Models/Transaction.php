<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 
        'category_id', 
        'amount', 
        'transaction_date', 
        'description'
    ];

    // Logika Hitung Saldo Otomatis (Complex Logic)
    public static function calculateBalance()
    {
        $income = self::whereHas('category', fn($q) => $q->where('type', 'income'))->sum('amount');
        $expense = self::whereHas('category', fn($q) => $q->where('type', 'expense'))->sum('amount');
        return $income - $expense;
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}