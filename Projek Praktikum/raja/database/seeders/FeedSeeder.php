<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;   
use Illuminate\Database\Seeder;
use App\Models\Feed; 


class FeedSeeder extends Seeder
 {
public function run(): void
{
    // Gunakan transaksi agar lebih cepat
    \DB::transaction(function () {
        $totalData = 1000000;
        $perBatch = 5000;

        for ($i = 0; $i < ($totalData / $perBatch); $i++) {
            // Gunakan make() untuk mendapatkan array data, lalu insert() untuk simpan ke DB
            $data = Feed::factory()->count($perBatch)->make()->toArray();
            Feed::insert($data);
        }
    });
}
}