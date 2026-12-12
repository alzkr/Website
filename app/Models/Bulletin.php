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
        'heyzine_url',
        'file',
    ];

    /**
     * Ambil alamat flipbook Heyzine dari isian admin.
     *
     * Admin boleh menempelkan tautan (https://heyzine.com/flip-book/xxxx.html)
     * atau seluruh kode embed <iframe ... src="..."> dari menu Share > Web / Embed.
     * Hanya alamat https di domain heyzine.com yang diterima, supaya halaman
     * tidak bisa menyematkan situs lain.
     */
    public static function rapikanUrlHeyzine(?string $isian): ?string
    {
        $isian = trim((string) $isian);

        if ($isian === '') {
            return null;
        }

        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $isian, $m)) {
            $isian = html_entity_decode($m[1]);
        }

        $host = strtolower((string) parse_url($isian, PHP_URL_HOST));
        $aman = parse_url($isian, PHP_URL_SCHEME) === 'https'
            && ($host === 'heyzine.com' || str_ends_with($host, '.heyzine.com'));

        return $aman ? $isian : null;
    }

    /** Alamat flipbook yang aman untuk di-embed, atau null. */
    public function urlHeyzine(): ?string
    {
        return self::rapikanUrlHeyzine($this->heyzine_url);
    }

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
