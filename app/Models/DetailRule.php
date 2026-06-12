<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailRule extends Model
{
    protected $table = 'detail_rule';
    public $timestamps = false;

    protected $fillable = [
        'id_rule',
        'id_gejala'
    ];
}
