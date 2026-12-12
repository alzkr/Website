<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
    ];

    /** URL /berita/{slug} memakai slug, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Isi artikel yang aman ditampilkan sebagai HTML.
     *
     * Artikel baru ditulis dengan RichEditor (HTML) dan dibersihkan dari tag berbahaya.
     * Artikel lama yang berupa teks biasa diubah baris barunya menjadi <br>.
     */
    public function isiHtml(): string
    {
        $isi = (string) $this->content;

        if ($isi === strip_tags($isi)) {
            return nl2br(e($isi));
        }

        return Str::sanitizeHtml($isi);
    }

    /** Ringkasan teks polos untuk kartu berita dan deskripsi halaman. */
    public function ringkasan(int $panjang = 160): string
    {
        $teks = html_entity_decode(strip_tags(str_replace(['<br>', '</p>'], ' ', (string) $this->content)));

        return Str::limit(trim(preg_replace('/\s+/', ' ', $teks)), $panjang);
    }
}
