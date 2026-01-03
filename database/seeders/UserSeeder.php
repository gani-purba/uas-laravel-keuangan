<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('041104'),
            'role' => 'admin',
        ]);

        // Membuat Akun User Biasa
        User::create([
            'name' => 'Anggota Organisasi',
            'email' => 'user@gmail.com',
            'password' => Hash::make('041104'),
            'role' => 'user',
        ]);
    }
}