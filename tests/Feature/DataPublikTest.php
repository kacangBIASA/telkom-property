<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

// Milik Orang B (Data dan Publik): login, profil, wilayah, aset, dan katalog publik.
class DataPublikTest extends TestCase
{
    use RefreshDatabase;


    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // tes tidak bergantung pada hasil `npm run build`
    }

    private function admin(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::first();
    }

    public function test_tanpa_login_diarahkan_ke_login(): void
    {
        $this->get('/aset')->assertRedirect('/login');
    }

    public function test_login_salah_dan_benar(): void
    {
        $this->admin();
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => 'admin', 'password' => 'password'])->assertRedirect('/dashboard');
    }

    public function test_validasi_aset(): void
    {
        $u = $this->admin();
        $base = ['wilayah_id' => 1, 'kode_aset' => 'X-1', 'nama_aset' => 'X', 'jenis' => 'gedung', 'luas_tanah' => 100,
            'luas_gedung' => 50, 'space_idle_gedung' => 20, 'lebar_jalan' => 5, 'status_utilisasi' => 'kosong'];
        $this->actingAs($u)->post('/aset', array_merge($base, ['space_idle_gedung' => 0]))->assertSessionHasErrors('space_idle_gedung');
        $this->actingAs($u)->post('/aset', array_merge($base, ['space_idle_gedung' => 60]))->assertSessionHasErrors('space_idle_gedung');
        $this->actingAs($u)->post('/aset', array_merge($base, ['lebar_jalan' => 0]))->assertSessionHasErrors('lebar_jalan');
        $this->actingAs($u)->post('/aset', array_merge($base, ['luas_tanah' => 'abc']))->assertSessionHasErrors('luas_tanah');
        $this->actingAs($u)->post('/aset', $base)->assertSessionHasNoErrors();
    }

    public function test_ubah_password_validasi(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->put('/profil/password', ['password_lama' => 'salah', 'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'])->assertSessionHasErrors('password_lama');
        $this->actingAs($u)->put('/profil/password', ['password_lama' => 'password', 'password' => 'abc', 'password_confirmation' => 'abc'])->assertSessionHasErrors('password');
    }

    public function test_halaman_data_dan_publik_tampil(): void
    {
        $u = $this->admin();
        foreach (['/', '/katalog', '/katalog/1', '/wilayah', '/aset', '/aset/create', '/aset/1', '/aset/1/edit', '/profil'] as $url) {
            $this->actingAs($u)->get($url)->assertOk();
        }
    }

    public function test_katalog_publik_tanpa_login(): void
    {
        $this->admin();
        Aset::first()->update(['keterangan' => 'RAHASIA-INTERNAL']);
        $terpakai = Aset::create(['wilayah_id' => 1, 'kode_aset' => 'T-1', 'nama_aset' => 'Aset Terpakai', 'jenis' => 'gedung',
            'luas_tanah' => 10, 'luas_gedung' => 10, 'lebar_jalan' => 5, 'status_utilisasi' => 'terpakai']);

        $this->get('/katalog')->assertOk()->assertSee('Plasa Telkom')->assertSee('Aset Terpakai');
        $this->get('/katalog/1')->assertOk()->assertDontSee('RAHASIA-INTERNAL');
        $this->get("/katalog/{$terpakai->id}")->assertOk();
        $this->get('/katalog?q=plasa')->assertSee('Plasa Telkom')->assertDontSee('Sukowono');
        $this->get('/katalog/export-pdf')->assertOk();
        $this->get('/katalog/1/pdf')->assertOk();
        $this->get('/aset')->assertRedirect('/login');
    }

    public function test_upload_dan_hapus_gambar_aset(): void
    {
        $u = $this->admin();
        $a = Aset::first();
        $base = ['wilayah_id' => $a->wilayah_id, 'kode_aset' => $a->kode_aset, 'nama_aset' => $a->nama_aset, 'jenis' => 'gedung',
            'luas_tanah' => 3000, 'luas_gedung' => 2000, 'space_idle_gedung' => 100, 'lebar_jalan' => 8, 'status_utilisasi' => 'sebagian'];
        $this->actingAs($u)->put("/aset/{$a->id}", $base + ['gambar' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')]])->assertSessionHasNoErrors();
        $this->assertSame(2, $a->gambar()->count());
        $g = $a->gambar()->first();
        $this->assertFileExists(public_path($g->path));
        $this->actingAs($u)->put("/aset/{$a->id}", $base + ['hapus_gambar' => [$g->id]]);
        $this->assertSame(1, $a->gambar()->count());
        $this->assertFileDoesNotExist(public_path($g->path));
        $a->gambar->each(fn ($x) => @unlink(public_path($x->path)));
    }

        public function test_wilayah_dengan_aset_terhapus_tidak_bisa_dihapus(): void
    {
        $u = $this->admin();
        $w = Wilayah::create(['nama_wilayah' => 'Uji', 'kabupaten' => 'Uji']);
        Aset::create(['wilayah_id' => $w->id, 'kode_aset' => 'U-1', 'nama_aset' => 'Aset Uji', 'jenis' => 'gedung',
            'luas_tanah' => 10, 'luas_gedung' => 10, 'lebar_jalan' => 5, 'status_utilisasi' => 'terpakai'])->delete();

        $this->actingAs($u)->delete("/wilayah/{$w->id}")->assertSessionHasErrors('hapus');
        $this->assertModelExists($w);
    }

        public function test_angka_tombol_status_tetap_saat_disaring(): void
    {
        $this->admin();
        $html = $this->get('/katalog?status=kosong')->assertOk()->getContent();

        foreach (['Semua' => 17, 'Kosong' => 3, 'Sebagian' => 13] as $label => $angka) {
            $this->assertMatchesRegularExpression('/'.$label.'<span[^>]*>'.$angka.'<\/span>/', $html);
        }
    }

        public function test_rekomendasi_hanya_dari_wilayah_yang_sama(): void
    {
        $this->admin();
        $aset = Aset::where('kode_aset', 'TKS-001')->firstOrFail();

        $this->get("/katalog/{$aset->id}")->assertOk()
            ->assertViewHas('lainnya', fn ($lainnya) => $lainnya->isNotEmpty() && $lainnya->every(fn ($x) => $x->wilayah_id === $aset->wilayah_id));
    }

        public function test_username_tidak_valid_menampilkan_pesan_indonesia(): void
    {
        $this->actingAs($this->admin())->put('/profil', ['name' => 'Admin', 'username' => 'ada spasi'])
            ->assertSessionHasErrors(['username' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.']);
    }
}
