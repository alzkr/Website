<?php

namespace Tests\Feature;

use App\Services\BmkgService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DataBmkgTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(now('Asia/Makassar')->setTime(7, 30)->utc());

        config([
            'services.bmkg.api_key' => 'kunci-tes',
            'services.bmkg.base_url' => 'https://api.bmkg.test',
            'services.bmkg.default_adm4' => '53.11.16.1004',
        ]);
    }

    /** Respons palsu yang meniru bentuk data API BMKG. */
    private function fakeApi(array $nowcastingDaftar = [], array $nowcastingDetail = []): void
    {
        $hari = now('Asia/Makassar')->toDateString();
        $jam = fn (string $tgl, int $h, int $t, string $cuaca) => [
            'local_datetime' => sprintf('%s %02d:00:00', $tgl, $h), 't' => $t, 'weather_desc' => $cuaca,
            'hu' => 80, 'ws' => 18.52, 'wd' => 'SE', 'tp' => 0.5, 'image' => 'https://ikon.test/cerah berawan-am.svg',
            'analysis_date' => '2026-12-12T12:00:00',
        ];
        $hariKe = fn (int $n) => now('Asia/Makassar')->addDays($n)->toDateString();

        Http::fake([
            'api.bmkg.test/present-weather*' => Http::response(['data' => [
                'lokasi' => ['kotkab' => 'Sumba Timur', 'desa' => 'Mauliru', 'adm4' => '53.11.16.1004'],
                'cuaca' => ['t' => 30, 'weather_desc' => 'Cerah', 'hu' => 70, 'ws' => 18.52, 'wd' => 'SE', 'tcc' => 40,
                    'local_datetime' => "{$hari} 07:20:00", 'image' => 'https://ikon.test/cerah-am.svg'],
            ]]),
            'api.bmkg.test/prakiraan-cuaca*' => Http::response(['data' => [['cuaca' => [
                collect(range(0, 23))->map(fn ($h) => $jam($hari, $h, 24 + intdiv($h, 3), $h < 12 ? 'Cerah' : 'Hujan Ringan'))->all(),
                collect(range(0, 23))->map(fn ($h) => $jam($hariKe(1), $h, 23, 'Berawan'))->all(),
                collect(range(0, 23))->map(fn ($h) => $jam($hariKe(2), $h, 22, 'Hujan Sedang'))->all(),
                collect(range(0, 23))->map(fn ($h) => $jam($hariKe(3), $h, 21, 'Cerah'))->all(),
            ]]]]),
            'api.bmkg.test/cuaca-bandara?icao=WATU' => Http::response([
                'icao_id' => 'WATU', 'station_name' => 'Umbu Mehang Kunda - Waingapu',
                'last_observation' => 'METAR WATU 121530Z 19006KT 5000 SCT020 27/24 Q1010|NOSIG=',
                'last_forecast' => 'TAF WATU 121100Z 1212/1312 20007KT 5000 BKN019=',
                'data' => [
                    ['datetime' => "{$hari} 07:00:00", 'time' => '07:00', 'wind_direction' => 'Selatan', 'wind_speed' => '11.1',
                        'visibility' => '5.0', 'weather' => 'Berawan', 'temp' => '27', 'pressure' => '1010', 'icon' => 'https://ikon.test/b.png'],
                    ['datetime' => "{$hari} 08:00:00", 'time' => '08:00', 'wind_direction' => 'Selatan', 'wind_speed' => '13.0',
                        'visibility' => '6.0', 'weather' => 'Cerah', 'icon' => 'https://ikon.test/c.png'],
                ],
            ]),
            'api.bmkg.test/cuaca-bandara?icao=WATK' => Http::response([
                'icao_id' => 'WATK', 'station_name' => 'Tambolaka - Sumba Barat', 'last_observation' => [],
                'last_forecast' => 'TAF WATK 121100Z 1212/1312 20006KT 5000 BKN019=', 'data' => [],
            ]),
            'api.bmkg.test/nowcasting' => Http::response($nowcastingDaftar),
            'api.bmkg.test/nowcasting/*' => fn ($request) => Http::response(
                $nowcastingDetail[basename(parse_url($request->url(), PHP_URL_PATH))] ?? ['message' => 'Tidak ada'],
                isset($nowcastingDetail[basename(parse_url($request->url(), PHP_URL_PATH))]) ? 200 : 404,
            ),
        ]);
    }

    private function peringatan(string $kode, string $provinsi, string $isi, string $berakhir): array
    {
        return [
            'daftar' => ['id_wilayah' => $kode, 'headline' => "Peringatan Dini Cuaca {$provinsi}"],
            'detail' => [
                'id_wilayah' => $kode, 'headline' => "Peringatan Dini Cuaca {$provinsi}", 'description' => $isi,
                'date_start' => now('Asia/Makassar')->format('Y-m-d H:i:s'), 'expired' => $berakhir,
                'timezone' => 'UTC +0800', 'infografis' => 'https://ikon.test/info.jpg',
            ],
        ];
    }

    public function test_konversi_km_per_jam_ke_knot(): void
    {
        $this->assertSame(6, BmkgService::keKnot('11.1'));
        $this->assertSame(10, BmkgService::keKnot(18.52));
        $this->assertNull(BmkgService::keKnot(null));
    }

    public function test_cuaca_terkini_memakai_knot_ikon_dan_jam(): void
    {
        $this->fakeApi();

        $this->get('/')
            ->assertOk()
            ->assertSee('10 knot')
            ->assertSee('dari Tenggara')
            ->assertSee('https://ikon.test/cerah-am.svg')
            ->assertSee('07.20 WITA');
    }

    public function test_prakiraan_tiga_hari_dan_per_tiga_jam(): void
    {
        $this->fakeApi();

        $prakiraan = app(BmkgService::class)->prakiraan();

        $this->assertCount(3, $prakiraan['harian']);
        $this->assertSame(24, $prakiraan['harian'][0]['suhu_min']);
        $this->assertSame(31, $prakiraan['harian'][0]['suhu_maks']);
        $this->assertSame('Berawan', $prakiraan['harian'][1]['kondisi']);
        // Jam yang sudah lewat (sebelum 07.00) dibuang, lalu tiap 3 jam.
        $this->assertSame(now('Asia/Makassar')->toDateString().' 07:00:00', $prakiraan['per3jam'][0]['waktu']);
        $this->assertSame(now('Asia/Makassar')->toDateString().' 10:00:00', $prakiraan['per3jam'][1]['waktu']);
        $this->assertCount(8, $prakiraan['per3jam']);
        $this->assertStringContainsString('cerah%20berawan', $prakiraan['per3jam'][0]['ikon']);

        $this->get('/')->assertSee('Hari ini')->assertSee('Besok')->assertSee('24 JAM KE DEPAN');
    }

    public function test_cuaca_bandara_watu_dan_watk(): void
    {
        $this->fakeApi();

        $this->get('/')
            ->assertOk()
            ->assertSee('METAR WATU 121530Z 19006KT 5000 SCT020 27/24 Q1010 NOSIG')
            ->assertSee('6 knot')
            ->assertSee('Tambolaka - Sumba Barat')
            ->assertSee('Belum ada laporan METAR.')
            ->assertDontSee('WRKL');
    }

    public function test_peringatan_dini_hanya_untuk_sumba_dan_yang_masih_berlaku(): void
    {
        $nanti = now('Asia/Makassar')->addHours(2)->format('Y-m-d H:i:s');

        $ntt = $this->peringatan('CNT', 'Nusa Tenggara Timur', 'Hujan lebat di Kabupaten Sumba Timur: Kambera', $nanti);
        $flores = $this->peringatan('CNX', 'Nusa Tenggara Timur', 'Hujan lebat di Kabupaten Ende', $nanti);
        $papua = $this->peringatan('CPB', 'Papua Barat', 'Hujan lebat di Sumba (nama tempat lain)', $nanti);

        $this->fakeApi(
            [$ntt['daftar'], $flores['daftar'], $papua['daftar']],
            ['CNT' => $ntt['detail'], 'CNX' => $flores['detail'], 'CPB' => $papua['detail']],
        );

        $this->get('/')
            ->assertSee('PERINGATAN DINI CUACA NUSA TENGGARA TIMUR')
            ->assertSee('Kabupaten Sumba Timur: Kambera')
            ->assertDontSee('Kabupaten Ende')
            ->assertDontSee('PAPUA BARAT')
            ->assertSee('https://ikon.test/info.jpg');

    }

    public function test_peringatan_yang_sudah_berakhir_tidak_tampil(): void
    {
        $lewat = now('Asia/Makassar')->subHour()->format('Y-m-d H:i:s');
        $kedaluwarsa = $this->peringatan('CNT', 'Nusa Tenggara Timur', 'Hujan lebat di Sumba Barat', $lewat);
        $this->fakeApi([$kedaluwarsa['daftar']], ['CNT' => $kedaluwarsa['detail']]);
        $this->get('/')->assertDontSee('PERINGATAN DINI CUACA');
    }

    public function test_tanpa_peringatan_banner_tidak_tampil(): void
    {
        $this->fakeApi();

        $this->get('/')->assertOk()->assertDontSee('PERINGATAN DINI CUACA');
    }

    public function test_api_gagal_semua_bagian_tetap_tampil(): void
    {
        Http::fake(['*' => Http::response([], 500)]);

        $this->get('/')
            ->assertOk()
            ->assertSee('API Bermasalah')
            ->assertSee('Prakiraan belum dapat dimuat')
            ->assertSee('Data bandara belum dapat dimuat');
    }

    public function test_perintah_perbarui_data(): void
    {
        $this->fakeApi();

        $this->artisan('bmkg:perbarui-data --prakiraan')
            ->expectsOutput('Cuaca bandara WATU: OK')
            ->expectsOutput('Prakiraan lokasi bawaan: OK')
            ->assertSuccessful();

        $this->assertNotNull(cache('bmkg.bandara.WATU'));
        $this->assertNotNull(cache('bmkg.prakiraan.53.11.16.1004'));
    }
}
