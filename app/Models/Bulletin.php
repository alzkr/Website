<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    // Buka kunci agar data bisa diisi dari form dasbor admin
    protected $fillable = [
        'title',
        'edition',
        'description',
        'cover_image',
        'file',
    ];
}