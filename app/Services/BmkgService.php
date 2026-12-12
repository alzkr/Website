<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Semua pemanggilan API BMKG (https://api.bmkg.go.id, butuh header X-Api-Key).
 *
 * Konfigurasi (API key, URL, kode wilayah default) ada di config/services.php -> 'bmkg'.
 *
 * Pola cache: hanya hasil yang berhasil disimpan. Kalau API gagal, method mengembalikan null
 * (atau data pengganti) dan percobaan berikutnya langsung memanggil API lagi.
 * Perintah `php artisan bmkg:perbarui-data` (terjadwal) mengisi cache lebih dulu supaya
 * pengunjung tidak perlu menunggu API.
 */
class BmkgService
{
    /** Lama cache, dalam detik. Sedikit lebih lama dari jadwal pembaruan (10 menit / 1 jam). */
    public const TTL_CUACA = 1200;      // present weather, cuaca bandara, peringatan dini

    public const TTL_PRAKIRAAN = 7200;  // prakiraan cuaca

    /** Zona waktu Pulau Sumba. */
    public const ZONA_WAKTU = 'Asia/Makassar';

    /** 1 knot = 1,852 km/jam. API BMKG memberi kecepatan angin dalam km/jam. */
    public static function keKnot(mixed $kmPerJam): ?int
    {
        return is_numeric($kmPerJam) ? (int) round($kmPerJam / 1.852) : null;
    }

    /** Kode arah angin dari API (N, NE, ... "dari arah") ke singkatan Indonesia (U, TL, ...). */
    public static function arahAngin(?string $kode): ?string
    {
        return [
            'N' => 'Utara', 'NE' => 'Timur Laut', 'E' => 'Timur', 'SE' => 'Tenggara',
            'S' => 'Selatan', 'SW' => 'Barat Daya', 'W' => 'Barat', 'NW' => 'Barat Laut',
        ][strtoupper((string) $kode)] ?? $kode;
    }

    // ------------------------------------------------------------------
    // Cuaca terkini (present-weather)
    // ------------------------------------------------------------------

    /**
     * Cuaca terkini untuk satu desa (kode adm4). Endpoint ini hanya menerima adm4.
     *
     * @return array<string, mixed> Selalu berisi data; saat API gagal, 'kondisi' = 'API Bermasalah'.
     */
    public function presentWeather(?string $adm4 = null, bool $segarkan = false): array
    {
        $adm4 ??= config('services.bmkg.default_adm4');

        $cuaca = $this->ingat("bmkg.present_weather.{$adm4}", self::TTL_CUACA, $segarkan, function () use ($adm4) {
            $data = $this->get('present-weather', ['adm4' => $adm4])?->json('data');

            if (! is_array($data)) {
                return null;
            }

            $c = $data['cuaca'] ?? [];

            return [
                'adm4' => $data['lokasi']['adm4'] ?? null,
                'desa' => $data['lokasi']['desa'] ?? null,
                'kecamatan' => $data['lokasi']['kecamatan'] ?? null,
                'lokasi' => $data['lokasi']['kotkab'] ?? 'Tidak diketahui',
                'provinsi' => $data['lokasi']['provinsi'] ?? 'Indonesia',
                'suhu' => $c['t'] ?? '--',
                'kondisi' => $c['weather_desc'] ?? 'Tidak diketahui',
                'kelembapan' => $c['hu'] ?? '--',
                'angin_kt' => self::keKnot($c['ws'] ?? null),
                'arah_angin' => $c['wd'] ?? null,
                'jarak_pandang' => $c['vs_text'] ?? null,
                'tutupan_awan' => $c['tcc'] ?? null,
                'ikon' => self::urlIkon($c['image'] ?? null),
                'waktu' => $c['local_datetime'] ?? null,
            ];
        });

        return $cuaca ?? $this->cuacaPengganti();
    }

    // ------------------------------------------------------------------
    // Prakiraan cuaca 10 hari per jam (prakiraan-cuaca)
    // ------------------------------------------------------------------

    /**
     * Prakiraan untuk satu desa, sudah diringkas:
     * - 'harian': 3 hari (hari ini, besok, lusa) dengan suhu min/maks dan cuaca dominan
     * - 'per3jam': 8 titik ke depan (24 jam) dengan jarak 3 jam
     *
     * @return array{harian: list<array<string, mixed>>, per3jam: list<array<string, mixed>>, analisis: ?string}|null
     */
    public function prakiraan(?string $adm4 = null, bool $segarkan = false): ?array
    {
        $adm4 ??= config('services.bmkg.default_adm4');

        return $this->ingat("bmkg.prakiraan.{$adm4}", self::TTL_PRAKIRAAN, $segarkan, function () use ($adm4) {
            $hari = $this->get('prakiraan-cuaca', ['adm4' => $adm4])?->json('data.0.cuaca');

            if (! is_array($hari) || $hari === []) {
                return null;
            }

            $entri = collect($hari)->flatten(1)
                ->filter(fn ($e) => isset($e['local_datetime'], $e['t']))
                ->map(fn ($e) => [
                    'waktu' => $e['local_datetime'],
                    'suhu' => $e['t'],
                    'kondisi' => $e['weather_desc'] ?? '-',
                    'ikon' => self::urlIkon($e['image'] ?? null),
                    'kelembapan' => $e['hu'] ?? null,
                    'angin_kt' => self::keKnot($e['ws'] ?? null),
                    'arah_angin' => $e['wd'] ?? null,
                    'hujan_mm' => $e['tp'] ?? null,
                ])
                ->sortBy('waktu')
                ->values();

            // Buang jam yang sudah lewat (data bisa berumur beberapa jam).
            $sekarang = now(self::ZONA_WAKTU)->startOfHour()->format('Y-m-d H:i:s');
            $mendatang = $entri->filter(fn ($e) => $e['waktu'] >= $sekarang)->values();

            return [
                'harian' => $this->ringkasHarian($entri, 3),
                'per3jam' => $mendatang->filter(fn ($e, $i) => $i % 3 === 0)->take(8)->values()->all(),
                'analisis' => $hari[0][0]['analysis_date'] ?? null,
            ];
        });
    }

    /** @return list<array<string, mixed>> */
    private function ringkasHarian(Collection $entri, int $jumlahHari): array
    {
        $hariIni = now(self::ZONA_WAKTU)->toDateString();

        return $entri
            ->groupBy(fn ($e) => substr($e['waktu'], 0, 10))
            ->filter(fn ($_, $tanggal) => $tanggal >= $hariIni)
            ->take($jumlahHari)
            ->map(function (Collection $jam, string $tanggal) {
                // Cuaca dominan dihitung dari jam siang (06.00-18.00) bila ada.
                $siang = $jam->filter(fn ($e) => ($h = (int) substr($e['waktu'], 11, 2)) >= 6 && $h < 18);
                $acuan = $siang->isNotEmpty() ? $siang : $jam;
                $kondisi = $acuan->countBy('kondisi')->sortDesc()->keys()->first();

                return [
                    'tanggal' => $tanggal,
                    'suhu_min' => $jam->min('suhu'),
                    'suhu_maks' => $jam->max('suhu'),
                    'kondisi' => $kondisi,
                    'ikon' => $acuan->firstWhere('kondisi', $kondisi)['ikon'] ?? null,
                    'kelembapan_maks' => $jam->max('kelembapan'),
                    'hujan_mm' => round((float) $jam->sum('hujan_mm'), 1),
                ];
            })
            ->values()
            ->all();
    }

    // ------------------------------------------------------------------
    // Cuaca bandara (cuaca-bandara)
    // ------------------------------------------------------------------

    /**
     * METAR, TAF, dan prakiraan per jam untuk satu bandara (kode ICAO, mis. WATU).
     *
     * @return array<string, mixed>|null
     */
    public function cuacaBandara(string $icao, bool $segarkan = false): ?array
    {
        $icao = strtoupper($icao);

        return $this->ingat("bmkg.bandara.{$icao}", self::TTL_CUACA, $segarkan, function () use ($icao) {
            $data = $this->get('cuaca-bandara', ['icao' => $icao])?->json();

            if (! is_array($data) || empty($data['icao_id'])) {
                return null;
            }

            $teks = fn ($v) => is_string($v) && $v !== '' ? rtrim(str_replace('|', ' ', $v), '=') : null;

            $jam = collect($data['data'] ?? [])->map(fn ($e) => [
                'waktu' => $e['datetime'] ?? null,
                'jam' => $e['time'] ?? null,
                'kondisi' => $e['weather'] ?? null,
                'ikon' => self::urlIkon($e['icon'] ?? null),
                'angin_kt' => self::keKnot($e['wind_speed'] ?? null),
                'arah_angin' => $e['wind_direction'] ?? null,
                'jarak_pandang_km' => $e['visibility'] ?? null,
                'suhu' => $e['temp'] ?? null,
                'titik_embun' => $e['dew_point'] ?? null,
                'tekanan' => $e['pressure'] ?? null,
            ]);

            return [
                'icao' => $data['icao_id'],
                'nama' => $data['station_name'] ?? $icao,
                'metar' => $teks($data['last_observation'] ?? null),
                'taf' => $teks($data['last_forecast'] ?? null),
                'terkini' => $jam->first(),
                'berikutnya' => $jam->slice(1, 6)->values()->all(),
            ];
        });
    }

    // ------------------------------------------------------------------
    // Peringatan dini cuaca (nowcasting)
    // ------------------------------------------------------------------

    /**
     * Peringatan dini cuaca NTT yang masih berlaku dan menyebut wilayah Sumba.
     *
     * `/nowcasting` memberi daftar peringatan aktif semua provinsi; peringatan NTT dicari dari
     * judulnya (kode wilayah NTT tidak dipakai supaya tidak bergantung pada tebakan kode).
     * Mengembalikan [] bila tidak ada peringatan, null bila API gagal.
     *
     * @return list<array<string, mixed>>|null
     */
    public function peringatanDini(bool $segarkan = false): ?array
    {
        return $this->ingat('bmkg.peringatan_dini', self::TTL_CUACA, $segarkan, function () {
            $daftar = $this->get('nowcasting')?->json();

            if (! is_array($daftar)) {
                return null;
            }

            return collect($daftar)
                ->filter(fn ($p) => str_contains((string) ($p['headline'] ?? ''), config('services.bmkg.provinsi')))
                ->map(fn ($p) => $this->get('nowcasting/'.rawurlencode($p['id_wilayah'] ?? ''))?->json())
                ->filter(fn ($p) => is_array($p)
                    && stripos((string) ($p['description'] ?? ''), config('services.bmkg.kata_kunci_wilayah')) !== false
                    && ! $this->sudahLewat($p['expired'] ?? null, $p['timezone'] ?? null))
                ->map(fn ($p) => [
                    'judul' => $p['headline'] ?? 'Peringatan Dini Cuaca',
                    'isi' => trim((string) ($p['description'] ?? '')),
                    'mulai' => $p['date_start'] ?? null,
                    'berakhir' => $p['expired'] ?? null,
                    'zona' => self::singkatanZona($p['timezone'] ?? null),
                    'infografis' => $p['infografis'] ?? null,
                ])
                ->values()
                ->all();
        });
    }

    private function sudahLewat(?string $waktu, ?string $zona): bool
    {
        if (! $waktu) {
            return false;
        }

        try {
            $offset = preg_match('/([+-]\d{2})(\d{2})/', (string) $zona, $m) ? "{$m[1]}:{$m[2]}" : '+08:00';

            return CarbonImmutable::parse($waktu, $offset)->isPast();
        } catch (Throwable) {
            return false;
        }
    }

    private static function singkatanZona(?string $zona): string
    {
        return match (true) {
            str_contains((string) $zona, '+0700') => 'WIB',
            str_contains((string) $zona, '+0900') => 'WIT',
            default => 'WITA',
        };
    }

    // ------------------------------------------------------------------
    // Daftar wilayah administrasi (prakiraan-cuaca/adm)
    // ------------------------------------------------------------------

    /**
     * Isi satu tingkat saja, mis. ['adm2' => '53.11'] untuk kecamatan di Sumba Timur.
     * Melempar exception bila API gagal, karena dipakai oleh perintah artisan.
     *
     * @return list<array<string, mixed>>
     */
    public function daftarWilayah(array $parameter): array
    {
        return $this->klien(20)
            ->retry(3, 1000)
            ->get($this->url('prakiraan-cuaca/adm'), $parameter)
            ->throw()
            ->json() ?? [];
    }

    // ------------------------------------------------------------------
    // Bantuan
    // ------------------------------------------------------------------

    /** Ambil dari cache; kalau kosong (atau dipaksa segarkan), panggil API dan simpan hanya bila berhasil. */
    private function ingat(string $kunci, int $ttl, bool $segarkan, callable $ambil): mixed
    {
        if (! $segarkan && ($tersimpan = Cache::get($kunci)) !== null) {
            return $tersimpan;
        }

        $hasil = $ambil();

        if ($hasil !== null) {
            Cache::put($kunci, $hasil, $ttl);

            return $hasil;
        }

        // Pembaruan terjadwal gagal: tetap pakai data lama yang masih ada di cache.
        return Cache::get($kunci);
    }

    /** GET ke API BMKG. Mengembalikan null (dan mencatat log) bila gagal atau 404. */
    private function get(string $path, array $parameter = []): ?Response
    {
        try {
            $response = $this->klien()->get($this->url($path), $parameter);
        } catch (ConnectionException $e) {
            Log::warning('API BMKG tidak bisa dihubungi', ['path' => $path, 'pesan' => $e->getMessage()]);

            return null;
        }

        if ($response->status() === 404) {
            return null; // mis. nowcasting: "Tidak ada peringatan dini cuaca aktif"
        }

        if (! $response->successful()) {
            Log::warning('API BMKG mengembalikan error', ['path' => $path, 'status' => $response->status()]);

            return null;
        }

        return $response;
    }

    private function klien(int $timeout = 10)
    {
        return Http::timeout($timeout)->withHeaders([
            'X-Api-Key' => config('services.bmkg.api_key'),
            'Accept' => 'application/json',
        ]);
    }

    private function url(string $path): string
    {
        return rtrim(config('services.bmkg.base_url'), '/').'/'.ltrim($path, '/');
    }

    /** URL ikon dari API kadang berisi spasi (mis. "cerah berawan-pm.svg"). */
    private static function urlIkon(?string $url): ?string
    {
        return $url ? str_replace(' ', '%20', $url) : null;
    }

    /** Data pengganti saat API BMKG gagal, supaya halaman tetap tampil. */
    private function cuacaPengganti(): array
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
            'angin_kt' => null,
            'arah_angin' => null,
            'jarak_pandang' => null,
            'tutupan_awan' => null,
            'ikon' => null,
            'waktu' => null,
        ];
    }
}
