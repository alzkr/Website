<?php

namespace Tests\Feature;

use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PilihLokasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        config([
            'services.bmkg.api_key' => 'kunci-tes',
            'services.bmkg.base_url' => 'https://api.bmkg.test',
            'services.bmkg.default_adm4' => '53.11.16.1004',
            'services.bmkg.wilayah_adm2' => ['53.11'],
        ]);

        Http::fake([
            'api.bmkg.test/present-weather*' => Http::response([
                'data' => ['lokasi' => ['kotkab' => 'Sumba'], 'cuaca' => ['t' => 30, 'weather_desc' => 'Cerah']],
            ]),
        ]);
    }

    private function isiWilayah(): void
    {
        Wilayah::insert([
            ['adm4' => '53.11.16.1004', 'adm3' => '53.11.16', 'adm2' => '53.11', 'kabupaten' => 'Sumba Timur', 'kecamatan' => 'Kambera', 'desa' => 'Mauliru', 'lat' => -9.6851, 'lon' => 120.2960],
            ['adm4' => '53.11.01.1001', 'adm3' => '53.11.01', 'adm2' => '53.11', 'kabupaten' => 'Sumba Timur', 'kecamatan' => 'Kota Waingapu', 'desa' => 'Kambajawa', 'lat' => -9.6656, 'lon' => 120.2476],
            ['adm4' => '53.12.04.2017', 'adm3' => '53.12.04', 'adm2' => '53.12', 'kabupaten' => 'Sumba Barat', 'kecamatan' => 'Tana Righu', 'desa' => 'Kalebu Ana Kaka', 'lat' => -9.5300, 'lon' => 119.4100],
        ]);
    }

    public function test_sync_wilayah_menyimpan_desa_dari_api(): void
    {
        Http::fake([
            'api.bmkg.test/prakiraan-cuaca/adm?adm2=53.11' => Http::response([
                ['adm2' => '53.11', 'adm3' => '53.11.16', 'kotkab' => 'Sumba Timur', 'kecamatan' => 'Kambera'],
            ]),
            'api.bmkg.test/prakiraan-cuaca/adm?adm3=53.11.16' => Http::response([
                ['adm2' => '53.11', 'adm3' => '53.11.16', 'adm4' => '53.11.16.1004', 'kotkab' => 'Sumba Timur', 'kecamatan' => 'Kambera', 'desa' => 'Mauliru', 'lat' => -9.68, 'lon' => 120.29],
                ['adm2' => '53.11', 'adm3' => '53.11.16', 'adm4' => '53.11.16.1005', 'kotkab' => 'Sumba Timur', 'kecamatan' => 'Kambera', 'desa' => 'Mau Hau', 'lat' => -9.67, 'lon' => 120.30],
            ]),
        ]);

        $this->artisan('bmkg:sync-wilayah')->assertSuccessful();
        $this->artisan('bmkg:sync-wilayah')->assertSuccessful(); // aman dijalankan ulang

        $this->assertSame(2, Wilayah::count());
        $this->assertSame('Mau Hau', Wilayah::find('53.11.16.1005')->desa);
    }

    public function test_beranda_memakai_desa_yang_dipilih(): void
    {
        $this->isiWilayah();

        $this->get('/?wilayah=53.12.04.2017')
            ->assertOk()
            ->assertSee('Kalebu Ana Kaka')
            ->assertSee('Kec. Tana Righu, Sumba Barat')
            ->assertSee('PILIH LOKASI');

        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'present-weather') && ($r->data()['adm4'] ?? null) === '53.12.04.2017');
    }

    public function test_kode_wilayah_tidak_dikenal_memakai_default(): void
    {
        $this->isiWilayah();

        $this->get('/?wilayah=99.99.99.9999')
            ->assertOk()
            ->assertSee('Mauliru');

        Http::assertNotSent(fn (Request $r) => ($r->data()['adm4'] ?? null) === '99.99.99.9999');
    }

    public function test_beranda_tetap_jalan_tanpa_data_wilayah(): void
    {
        $this->get('/')->assertOk()->assertDontSee('PILIH LOKASI');
    }

    public function test_lokasi_saya_diarahkan_ke_desa_terdekat(): void
    {
        $this->isiWilayah();

        // Titik di Kota Waingapu
        $this->get('/lokasi/terdekat?lat=-9.66&lon=120.25')
            ->assertRedirect('/?wilayah=53.11.01.1001')
            ->assertSessionMissing('lokasi_pesan');
    }

    public function test_lokasi_di_luar_sumba_diberi_pesan(): void
    {
        $this->isiWilayah();

        // Kupang
        $this->get('/lokasi/terdekat?lat=-10.17&lon=123.6')
            ->assertRedirect()
            ->assertSessionHas('lokasi_pesan', fn ($pesan) => str_contains($pesan, 'di luar Pulau Sumba'));
    }

    public function test_lokasi_saya_menolak_koordinat_tidak_valid(): void
    {
        $this->get('/lokasi/terdekat?lat=abc&lon=999')->assertSessionHasErrors(['lat', 'lon']);
    }
}
