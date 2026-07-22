<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokDarah extends Model
{
    protected $table = 'blood_stocks';

    protected $fillable = [
        'blood_type',
        'rhesus',
        'jumlah_kantong',
        'location',
        'status',
    ];
}