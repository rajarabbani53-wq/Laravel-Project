<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StokDarah;

class BloodStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StokDarah::truncate();

        $now = now();

        StokDarah::insert([

            [
                'blood_type' => 'A',
                'rhesus' => '+',
                'jumlah_kantong' => 25,
                'location' => 'PMI Kota Jakarta',
                'status' => 'Aman',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'A',
                'rhesus' => '-',
                'jumlah_kantong' => 7,
                'location' => 'PMI Kota Jakarta',
                'status' => 'Menipis',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'B',
                'rhesus' => '+',
                'jumlah_kantong' => 30,
                'location' => 'PMI Kota Bandung',
                'status' => 'Aman',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'B',
                'rhesus' => '-',
                'jumlah_kantong' => 5,
                'location' => 'PMI Kota Bandung',
                'status' => 'Kritis',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'AB',
                'rhesus' => '+',
                'jumlah_kantong' => 18,
                'location' => 'PMI Kota Surabaya',
                'status' => 'Aman',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'AB',
                'rhesus' => '-',
                'jumlah_kantong' => 4,
                'location' => 'PMI Kota Surabaya',
                'status' => 'Kritis',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'O',
                'rhesus' => '+',
                'jumlah_kantong' => 40,
                'location' => 'PMI Kota Medan',
                'status' => 'Aman',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'blood_type' => 'O',
                'rhesus' => '-',
                'jumlah_kantong' => 8,
                'location' => 'PMI Kota Medan',
                'status' => 'Menipis',
                'created_at' => $now,
                'updated_at' => $now,
            ],

        ]);
    }
}
