<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin default untuk login
        User::create([
            'name' => 'Randa Admin',
            'email' => 'randa@gmail.com',
            'password' => Hash::make('12345'), // <- Ini nanti password Anda
        ]);
    }
}