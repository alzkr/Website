<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache; // Wajib ditambahkan untuk fitur Cache
use App\Models\Article; 
use App\Models\Station; 

Route::get('/', function () {
    
    // 1. Cek apakah ada request koordinat dari URL (hasil dari klik tombol deteksi lokasi browser)
    $lat = request('lat');
    $lon = request('lon');

    // 2. Tentukan parameter API dan nama Cache berdasarkan lokasi
    if ($lat && $lon) {
        $parameterApi = [
            'lat' => $lat,
            'lon' => $lon
        ];
        $cacheKey = 'weather_' . $lat . '_' . $lon;
    } else {
        $parameterApi = [
            'adm4' => config('services.bmkg.default_adm4'), // Default: Mauliru, Kambera, Sumba Timur
        ];
        $cacheKey = 'weather_default';
    }

    // 3. Ambil data dari Cache (selama 10 menit / 600 detik) atau tembak API jika Cache kosong
    $presentWeather = Cache::remember($cacheKey, 600, function () use ($parameterApi) {
        
        // Fungsi get() akan otomatis mengubah $parameterApi menjadi URL parameter yang benar
        // Contoh: ?lat=...&lon=... atau ?adm4=...
        $response = Http::timeout(10)
            ->withHeaders([
                'X-Api-Key' => config('services.bmkg.api_key'),
                'Accept'    => 'application/json',
            ])
            ->get(rtrim(config('services.bmkg.base_url'), '/') . '/present-weather', $parameterApi);

        if ($response->successful()) {
            $data = $response->json();
            
            return [
                'lokasi'        => $data['data']['lokasi']['kotkab'] ?? 'Tidak diketahui',
                'provinsi'      => $data['data']['lokasi']['provinsi'] ?? 'Indonesia',
                'suhu'          => $data['data']['cuaca']['t'] ?? '--',
                'kondisi'       => $data['data']['cuaca']['weather_desc'] ?? 'Tidak diketahui',
                'kelembapan'    => $data['data']['cuaca']['hu'] ?? '--',
                'angin'         => $data['data']['cuaca']['ws'] ?? '--',
                'jarak_pandang' => $data['data']['cuaca']['vs_text'] ?? '--',
                'ikon'          => null,
            ];
        }
        
        // Mengembalikan null jika respons dari BMKG gagal (misal: 500 atau 404)
        return null;
    });

    // 4. Penanganan Error (Jika API BMKG sedang down/gagal)
    // Tampilan web akan tetap aman dan tidak error layar putih
    if (!$presentWeather) {
        $presentWeather = [
            'lokasi'        => 'Gagal memuat cuaca',
            'provinsi'      => '--',
            'suhu'          => '--',
            'kondisi'       => 'API Bermasalah',
            'kelembapan'    => '--',
            'angin'         => '--',
            'jarak_pandang' => '--',
            'ikon'          => null,
        ];
    }

    // 5. Muat data lainnya dan tampilkan View
    $articles = Article::latest()->get();
    $stations = Station::all();
    
    return view('welcome', compact('articles', 'presentWeather', 'stations'));
});