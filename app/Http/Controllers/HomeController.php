<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Bulletin;
use App\Models\Wilayah;
use App\Services\BmkgService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, BmkgService $bmkg)
    {
        $daftarWilayah = Wilayah::orderBy('kabupaten')->orderBy('kecamatan')->orderBy('desa')
            ->get(['adm4', 'adm3', 'adm2', 'kabupaten', 'kecamatan', 'desa']);

        // ?wilayah=<kode adm4>. Hanya kode yang ada di tabel wilayah yang diterima,
        // supaya isi cache tidak bisa dibanjiri kode acak.
        $wilayah = $daftarWilayah->firstWhere('adm4', (string) $request->query('wilayah'))
            ?? $daftarWilayah->firstWhere('adm4', config('services.bmkg.default_adm4'));

        $adm4 = $wilayah?->adm4;

        $bandara = collect(config('services.bmkg.bandara'))
            ->map(fn ($nama, $icao) => $bmkg->cuacaBandara($icao))
            ->all();

        return view('welcome', [
            'peringatanDini' => $bmkg->peringatanDini() ?? [],
            'presentWeather' => $bmkg->presentWeather($adm4),
            'prakiraan' => $bmkg->prakiraan($adm4),
            'bandara' => $bandara,
            'wilayahTerpilih' => $wilayah,
            'daftarWilayah' => $daftarWilayah,
            'articles' => Article::latest()->take(3)->get(),
            'latestBulletin' => Bulletin::latest()->first(),
        ]);
    }
}
