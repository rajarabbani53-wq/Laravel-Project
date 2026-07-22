<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    // Ini sangat penting agar data bisa masuk ke database
    protected $fillable = ['nama_file', 'deskripsi', 'path_gambar'];
}