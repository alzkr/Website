<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Aset Vite tidak perlu dibangun untuk tes.
        $this->withoutVite();

        config([
            'services.bmkg.api_key' => 'kunci-tes',
            'services.bmkg.base_url' => 'https://api.bmkg.test',
            'services.bmkg.default_adm4' => '53.11.16.1004',
        ]);
    }

    public function test_beranda_menampilkan_cuaca_terkini_dari_api_bmkg(): void
    {
        Http::fake([
            'api.bmkg.test/*' => Http::response([
                'status' => 200,
                'data' => [
                    'lokasi' => ['kotkab' => 'Sumba Timur', 'provinsi' => 'Nusa Tenggara Timur'],
                    'cuaca' => ['t' => 31, 'weather_desc' => 'Cerah', 'hu' => 65, 'ws' => 12, 'vs_text' => '> 10 km'],
                ],
            ]),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sumba Timur')
            ->assertSee('Cerah')
            ->assertDontSee('API Bermasalah');

        Http::assertSent(fn (Request $request) => str_contains($request->url(), 'present-weather')
            && $request->hasHeader('X-Api-Key', 'kunci-tes')
            && $request['adm4'] === '53.11.16.1004');
    }

    public function test_beranda_tetap_tampil_saat_api_bmkg_error(): void
    {
        Http::fake(['api.bmkg.test/*' => Http::response(['error' => 'down'], 500)]);

        $this->get('/')
            ->assertOk()
            ->assertSee('API Bermasalah')
            ->assertSee('Publikasi');
    }

    public function test_beranda_tetap_tampil_saat_api_bmkg_tidak_bisa_dihubungi(): void
    {
        Http::fake(['api.bmkg.test/*' => Http::failedConnection()]);

        $this->get('/')
            ->assertOk()
            ->assertSee('API Bermasalah');
    }

    public function test_hasil_gagal_tidak_disimpan_di_cache(): void
    {
        Http::fake([
            'api.bmkg.test/present-weather*' => Http::sequence()
                ->push(['error' => 'down'], 500)
                ->push(['data' => ['lokasi' => ['kotkab' => 'Sumba Timur'], 'cuaca' => ['weather_desc' => 'Berawan']]]),
            '*' => Http::response([], 500),
        ]);

        $this->get('/')->assertSee('API Bermasalah');
        $this->get('/')->assertSee('Berawan');
    }

    public function test_artikel_terbaru_tampil_tanpa_tag_html(): void
    {
        Http::fake(['api.bmkg.test/*' => Http::response([], 500)]);

        Article::create([
            'title' => 'Musim Hujan di Sumba',
            'slug' => 'musim-hujan-di-sumba',
            'content' => '<p>Awal musim hujan <script>alert(1)</script>diperkirakan Desember.</p>',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Musim Hujan di Sumba')
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
