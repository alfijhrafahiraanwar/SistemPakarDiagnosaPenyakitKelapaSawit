<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $table = 'riwayat';

    protected $fillable = [
        'user_id',
        'nama',
        'penyakit',
        'gejala'
    ];
}
