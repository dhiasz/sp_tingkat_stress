<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosa extends Model
{
    protected $fillable = [
        'kode_diagnosa',
        'nama_diagnosa',
        'cf_min',
        'cf_max',
        'saran'
    ];

}
