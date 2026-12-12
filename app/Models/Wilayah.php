<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Satu desa/kelurahan (kode adm4) di Pulau Sumba.
 */
class Wilayah extends Model
{
    protected $table = 'wilayah';

    protected $primaryKey = 'adm4';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['adm4', 'adm3', 'adm2', 'kabupaten', 'kecamatan', 'desa', 'lat', 'lon'];

    protected $casts = [
        'lat' => 'float',
        'lon' => 'float',
    ];

    /**
     * Desa terdekat dari satu titik koordinat, beserta jaraknya dalam km.
     *
     * Jumlah desa hanya ratusan, jadi cukup dihitung di PHP (rumus haversine).
     *
     * @return array{0: ?self, 1: ?float}
     */
    public static function terdekat(float $lat, float $lon): array
    {
        $terdekat = null;
        $jarakMin = null;

        foreach (static::all(['adm4', 'kabupaten', 'kecamatan', 'desa', 'lat', 'lon']) as $wilayah) {
            $jarak = static::jarakKm($lat, $lon, $wilayah->lat, $wilayah->lon);

            if ($jarakMin === null || $jarak < $jarakMin) {
                [$terdekat, $jarakMin] = [$wilayah, $jarak];
            }
        }

        return [$terdekat, $jarakMin];
    }

    public static function jarakKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
