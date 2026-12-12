<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /** Jarak (km) dari desa terdekat yang masih dianggap "di Sumba". */
    private const BATAS_JARAK_KM = 30;

    /**
     * Tombol "Pakai lokasi saya": terima koordinat dari browser, cari desa terdekat,
     * lalu arahkan ke beranda dengan desa tersebut.
     */
    public function terdekat(Request $request)
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        [$wilayah, $jarak] = Wilayah::terdekat((float) $data['lat'], (float) $data['lon']);

        if ($wilayah === null) {
            return redirect()->route('home')->with('lokasi_pesan', 'Daftar wilayah belum tersedia.');
        }

        $pesan = $jarak > self::BATAS_JARAK_KM
            ? 'Lokasi Anda berada di luar Pulau Sumba. Ditampilkan cuaca desa terdekat: '.$wilayah->desa.'.'
            : null;

        return redirect()->route('home', ['wilayah' => $wilayah->adm4])->with('lokasi_pesan', $pesan);
    }
}
