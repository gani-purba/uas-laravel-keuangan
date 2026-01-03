<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Kategori: Untuk memisahkan jenis Pemasukan dan Pengeluaran [cite: 34]
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['income', 'expense']); // income = pemasukan, expense = pengeluaran
            $table->timestamps();
        });

        // 2. Tabel Transaksi: Mendukung logika stok/saldo dinamis (Pilar 2) 
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relasi ke pembuat transaksi [cite: 12]
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2); // Nominal uang
            $table->date('transaction_date'); // Mendukung filter tanggal [cite: 29]
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Activity Log: Wajib untuk Security & Audit (Pilar 1) 
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang melakukan [cite: 15]
            $table->string('action'); // Create, Update, atau Delete [cite: 15]
            $table->text('description'); // Detail spesifik (misal: "Mengubah nominal...") [cite: 16]
            $table->timestamps(); // Mencatat waktu aktivitas [cite: 15]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('categories');
    }
};