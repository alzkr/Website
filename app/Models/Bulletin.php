<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Bulletin extends Model
{
    protected $fillable = [
        'title',
        'edition',
        'description',
        'cover_image',
        'file',
    ];

    /** Nama file saat diunduh pengunjung, mis. "buletin-meteorologi-edisi-iv-april-2026.pdf". */
    public function namaFileUnduhan(): string
    {
        return Str::slug(trim($this->title.' '.$this->edition)).'.pdf';
    }

    public function fileTersedia(): bool
    {
        return filled($this->file) && Storage::disk('public')->exists($this->file);
    }
}
