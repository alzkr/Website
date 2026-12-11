<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Tambahkan baris kode ini untuk membuka kunci pengisian data
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
    ];
}