<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menambahkan kategori dasar untuk mendukung logika saldo otomatis
        Category::create([
            'name' => 'Pemasukan Kas',
            'type' => 'income'
        ]);

        Category::create([
            'name' => 'Biaya Operasional',
            'type' => 'expense'
        ]);

        Category::create([
            'name' => 'Hibah/Donasi',
            'type' => 'income'
        ]);
    }
}