<?php

namespace Tests\Feature;

use App\Filament\Resources\Bulletins\Pages\CreateBulletin;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Bulletin;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPenggunaDanBuletinTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->actingAs($this->admin);
        Filament::setCurrentPanel('admin');
    }

    public function test_admin_bisa_menambah_pengguna(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Petugas Berita',
                'email' => 'petugas@contoh.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'petugas@contoh.test')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_kata_sandi_kosong_saat_edit_tidak_mengubah_sandi_lama(): void
    {
        $user = User::factory()->create(['password' => 'sandi-lama-1']);

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm(['name' => 'Nama Baru', 'password' => '', 'password_confirmation' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertTrue(Hash::check('sandi-lama-1', $user->password));
    }

    public function test_akun_sendiri_tidak_bisa_dihapus(): void
    {
        $lain = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertTableActionHidden(DeleteAction::class, $this->admin)
            ->assertTableActionVisible(DeleteAction::class, $lain);
    }

    public function test_buletin_heyzine_tanpa_pdf_dan_kode_embed_dirapikan(): void
    {
        Livewire::test(CreateBulletin::class)
            ->fillForm([
                'title' => 'Buletin Iklim',
                'heyzine_url' => '<iframe allowfullscreen class="fp-iframe" src="https://heyzine.com/flip-book/abc123.html" style="width: 100%; height: 600px;"></iframe>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('https://heyzine.com/flip-book/abc123.html', Bulletin::firstOrFail()->heyzine_url);
    }

    public function test_buletin_wajib_heyzine_atau_pdf_dan_tolak_domain_lain(): void
    {
        Livewire::test(CreateBulletin::class)
            ->fillForm(['title' => 'Kosong'])
            ->call('create')
            ->assertHasFormErrors(['heyzine_url']);

        Livewire::test(CreateBulletin::class)
            ->fillForm(['title' => 'Jahat', 'heyzine_url' => 'https://contoh-jahat.test/flip.html'])
            ->call('create')
            ->assertHasFormErrors(['heyzine_url']);

        $this->assertSame(0, Bulletin::count());
    }

    public function test_halaman_buletin_menampilkan_preview_heyzine(): void
    {
        $buletin = Bulletin::create([
            'title' => 'Buletin Iklim', 'edition' => 'Edisi XII',
            'heyzine_url' => 'https://heyzine.com/flip-book/abc123.html',
        ]);

        $this->get('/buletin')->assertOk()->assertSee('Baca Buletin')->assertDontSee('File belum tersedia');

        $this->get("/buletin/{$buletin->id}")
            ->assertOk()
            ->assertSee('<iframe src="https://heyzine.com/flip-book/abc123.html"', false)
            ->assertDontSee('Unduh PDF');
    }

    public function test_url_heyzine_tidak_aman_tidak_di_embed(): void
    {
        $buletin = Bulletin::create(['title' => 'Lama', 'heyzine_url' => 'javascript:alert(1)']);

        $this->get("/buletin/{$buletin->id}")->assertOk()->assertDontSee('<iframe', false);
    }
}
