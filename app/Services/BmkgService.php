<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Mengambil data dari API BMKG.
 *
 * Konfigurasi (API key, URL, kode wilayah default) ada di config/services.php -> 'bmkg',
 * yang membaca nilai dari .env.
 */
class BmkgService
{
    /** Lama cache cuaca terkini, dalam detik. */
    private const CACHE_TTL = 600;

    /**
     * Cuaca terkini untuk satu wilayah (kode adm4 Kemendagri), default dari .env.
     *
     * Catatan: endpoint present-weather hanya menerima adm4. Parameter lat/lon ditolak
     * dengan error 400, jadi fitur "deteksi lokasi" lama tidak pernah berfungsi dan dihapus.
     *
     * @return array{adm4: ?string, desa: ?string, kecamatan: ?string, lokasi: string, provinsi: string, suhu: mixed, kondisi: string, kelembapan: mixed, angin: mixed, jarak_pandang: mixed, ikon: ?string}
     */
    public function presentWeather(?string $adm4 = null): array
    {
        $adm4 ??= config('services.bmkg.default_adm4');
        $parameter = ['adm4' => $adm4];
        $cacheKey = "bmkg.present_weather.{$adm4}";

        // Hanya hasil yang berhasil yang disimpan di cache; kalau API gagal, percobaan berikutnya
        // langsung memanggil API lagi, bukan menunggu 10 menit.
        $cuaca = Cache::get($cacheKey);

        if ($cuaca === null) {
            $cuaca = $this->fetchPresentWeather($parameter);

            if ($cuaca !== null) {
                Cache::put($cacheKey, $cuaca, self::CACHE_TTL);
            }
        }

        return $cuaca ?? $this->fallbackWeather();
    }

    private function fetchPresentWeather(array $parameter): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'X-Api-Key' => config('services.bmkg.api_key'),
                    'Accept' => 'application/json',
                ])
                ->get(rtrim(config('services.bmkg.base_url'), '/').'/present-weather', $parameter);
        } catch (ConnectionException $e) {
            Log::warning('API BMKG tidak bisa dihubungi', ['pesan' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('API BMKG mengembalikan error', ['status' => $response->status()]);

            return null;
        }

        $data = $response->json('data');

        return [
            'adm4' => $data['lokasi']['adm4'] ?? null,
            'desa' => $data['lokasi']['desa'] ?? null,
            'kecamatan' => $data['lokasi']['kecamatan'] ?? null,
            'lokasi' => $data['lokasi']['kotkab'] ?? 'Tidak diketahui',
            'provinsi' => $data['lokasi']['provinsi'] ?? 'Indonesia',
            'suhu' => $data['cuaca']['t'] ?? '--',
            'kondisi' => $data['cuaca']['weather_desc'] ?? 'Tidak diketahui',
            'kelembapan' => $data['cuaca']['hu'] ?? '--',
            'angin' => $data['cuaca']['ws'] ?? '--',
            'jarak_pandang' => $data['cuaca']['vs_text'] ?? '--',
            'ikon' => null,
        ];
    }

    /**
     * Daftar wilayah administrasi dari endpoint prakiraan-cuaca/adm.
     *
     * Isi satu tingkat saja, mis. ['adm1' => '53'] untuk semua kabupaten di NTT,
     * ['adm2' => '53.11'] untuk kecamatan di Sumba Timur, ['adm3' => '53.11.16'] untuk desa
     * di Kambera. Melempar exception bila API gagal, karena dipakai oleh perintah artisan.
     *
     * @return list<array<string, mixed>>
     */
    public function daftarWilayah(array $parameter): array
    {
        return Http::timeout(20)
            ->retry(3, 1000)
            ->withHeaders([
                'X-Api-Key' => config('services.bmkg.api_key'),
                'Accept' => 'application/json',
            ])
            ->get(rtrim(config('services.bmkg.base_url'), '/').'/prakiraan-cuaca/adm', $parameter)
            ->throw()
            ->json() ?? [];
    }

    /** Data pengganti saat API BMKG gagal, supaya halaman tetap tampil. */
    private function fallbackWeather(): array
    {
        return [
            'adm4' => null,
            'desa' => null,
            'kecamatan' => null,
            'lokasi' => 'Gagal memuat cuaca',
            'provinsi' => '--',
            'suhu' => '--',
            'kondisi' => 'API Bermasalah',
            'kelembapan' => '--',
            'angin' => '--',
            'jarak_pandang' => '--',
            'ikon' => null,
        ];
    }
}
