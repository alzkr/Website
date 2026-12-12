<?php

namespace Tests\Feature;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Models\Article;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminBeritaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel('admin');
    }

    public function test_admin_bisa_dibuka_di_luar_env_local(): void
    {
        $this->assertNotSame('local', config('app.env'));

        $this->get('/admin/articles')->assertOk();
    }

    public function test_slug_terisi_otomatis_dari_judul(): void
    {
        Livewire::test(CreateArticle::class)
            ->fillForm(['title' => 'Prakiraan Cuaca Akhir Pekan'])
            ->assertSchemaStateSet(['slug' => 'prakiraan-cuaca-akhir-pekan'])
            ->fillForm(['content' => '<p>Cerah berawan.</p>'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('prakiraan-cuaca-akhir-pekan', Article::first()->slug);
    }

    public function test_slug_harus_unik(): void
    {
        Article::create(['title' => 'A', 'slug' => 'sama', 'content' => 'x']);

        Livewire::test(CreateArticle::class)
            ->fillForm(['title' => 'B', 'slug' => 'sama', 'content' => '<p>x</p>'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }
}
