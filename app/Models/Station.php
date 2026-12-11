<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    // Buka kunci agar data bisa diisi dari form dasbor admin
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'temperature',
        'rainfall',
    ];
}