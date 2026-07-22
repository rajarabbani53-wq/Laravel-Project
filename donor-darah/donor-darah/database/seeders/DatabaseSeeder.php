<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StokDarah;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun demo
        User::updateOrCreate(
            [
                'email' => 'demo@donor.com',
            ],
            [
                'name' => 'Akun Demo',
                'password' => Hash::make('password123'),
                'blood_type' => 'O',
                'rhesus' => '+',
                'phone_number' => '081234567890',
                'location' => 'Pontianak',
            ]
        );

        // Kosongkan tabel stok darah
        StokDarah::truncate();

        // Isi data stok darah
        StokDarah::insert([
            [
                'blood_type' => 'A',
                'rhesus' => '+',
                'jumlah_kantong' => 35,
                'location' => 'PMI Pontianak',
                'status' => 'Aman',
            ],
            [
                'blood_type' => 'A',
                'rhesus' => '-',
                'jumlah_kantong' => 8,
                'location' => 'PMI Pontianak',
                'status' => 'Menipis',
            ],
            [
                'blood_type' => 'B',
                'rhesus' => '+',
                'jumlah_kantong' => 50,
                'location' => 'PMI Pontianak',
                'status' => 'Aman',
            ],
            [
                'blood_type' => 'B',
                'rhesus' => '-',
                'jumlah_kantong' => 5,
                'location' => 'PMI Pontianak',
                'status' => 'Kritis',
            ],
            [
                'blood_type' => 'AB',
                'rhesus' => '+',
                'jumlah_kantong' => 18,
                'location' => 'PMI Pontianak',
                'status' => 'Menipis',
            ],
            [
                'blood_type' => 'AB',
                'rhesus' => '-',
                'jumlah_kantong' => 3,
                'location' => 'PMI Pontianak',
                'status' => 'Kritis',
            ],
            [
                'blood_type' => 'O',
                'rhesus' => '+',
                'jumlah_kantong' => 60,
                'location' => 'PMI Pontianak',
                'status' => 'Aman',
            ],
            [
                'blood_type' => 'O',
                'rhesus' => '-',
                'jumlah_kantong' => 7,
                'location' => 'PMI Pontianak',
                'status' => 'Menipis',
            ],
        ]);
    }
}