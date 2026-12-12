<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Bulletin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::fake(['*' => Http::response([], 500)]);
    }

    private function artikel(string $judul, string $isi = 'Isi berita.'): Article
    {
        return Article::create(['title' => $judul, 'slug' => str($judul)->slug(), 'content' => $isi]);
    }

    public function test_daftar_berita_tampil_dan_bisa_dicari(): void
    {
        $this->artikel('Musim hujan tiba');
        $this->artikel('Gelombang tinggi di Selat Sumba');

        $this->get('/berita')->assertOk()->assertSee('Musim hujan tiba')->assertSee('Gelombang tinggi di Selat Sumba');

        $this->get('/berita?cari=gelombang')
            ->assertOk()
            ->assertSee('Gelombang tinggi di Selat Sumba')
            ->assertDontSee('Musim hujan tiba')
            ->assertSee('1 berita ditemukan');
    }

    public function test_detail_berita_memakai_slug_dan_membersihkan_html(): void
    {
        $this->artikel('Hujan lebat', '<p>Waspada <strong>hujan lebat</strong>.</p><script>alert(1)</script>');

        $this->get('/berita/hujan-lebat')
            ->assertOk()
            ->assertSee('<strong>hujan lebat</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_artikel_lama_teks_biasa_tetap_rapi(): void
    {
        $this->artikel('Teks lama', "Baris satu\nBaris dua & tiga");

        $this->get('/berita/teks-lama')->assertOk()->assertSee('Baris satu<br />', false)->assertSee('Baris dua &amp; tiga', false);
    }

    public function test_daftar_buletin_dan_unduh_pdf(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')->store('bulletins', 'public');

        $buletin = Bulletin::create(['title' => 'Buletin Meteorologi', 'edition' => 'Edisi IV', 'file' => $path]);
        Bulletin::create(['title' => 'Buletin Hilang', 'file' => 'bulletins/tidak-ada.pdf']);

        $this->get('/buletin')->assertOk()->assertSee('Buletin Meteorologi')->assertSee('Unduh PDF')->assertSee('File belum tersedia');

        $this->get("/buletin/{$buletin->id}/unduh")
            ->assertOk()
            ->assertDownload('buletin-meteorologi-edisi-iv.pdf');
    }

    public function test_unduh_buletin_tanpa_file_404(): void
    {
        Storage::fake('public');
        $buletin = Bulletin::create(['title' => 'Kosong', 'file' => 'bulletins/tidak-ada.pdf']);

        $this->get("/buletin/{$buletin->id}/unduh")->assertNotFound();
    }

    public function test_tentang_kami_tampil(): void
    {
        config(['stasiun.telepon' => '0387-123456']);

        $this->get('/tentang-kami')->assertOk()->assertSee('Tentang Kami')->assertSee('0387-123456');
    }

    public function test_menu_navigasi_tersambung(): void
    {
        $this->get('/')
            ->assertSee(route('berita.index'), false)
            ->assertSee(route('tentang'), false)
            ->assertSee('https://inasiam.bmkg.go.id', false)
            ->assertDontSee('href="#"', false);
    }
}
