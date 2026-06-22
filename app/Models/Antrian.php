<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $fillable = [
        'nama_pasien',
        'no_hp',
        'tanggal',
        'jam',
        'keluhan',
        'status',
    ];
}