<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\Perhitungan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Milik Orang A (Inti SPK): perhitungan, peringkat, dashboard, dan halaman peringkat publik.
class PerhitunganTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::first();
    }

    public function test_perhitungan_tersimpan_dan_snapshot_tetap(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->post('/perhitungan', ['judul' => 'Uji'])->assertRedirect();
        $p = Perhitungan::first();
        $this->assertSame(16, $p->hasil()->count());
        $this->assertEqualsWithDelta(0.926895, (float) $p->bobot()->orderBy('kriteria_id')->first()->bobot, 1e-4);
        $this->assertSame(1, $p->hasil()->first()->peringkat);

        Aset::query()->update(['space_idle_gedung' => 1]);
        Aset::first()->delete();
        $this->assertEqualsWithDelta(1.0, (float) $p->hasil()->first()->nilai_preferensi, 1e-4);
        $this->actingAs($u)->get("/perhitungan/{$p->id}")->assertOk();
        $this->actingAs($u)->get('/dashboard')->assertOk();
        $this->actingAs($u)->get("/perhitungan/{$p->id}/pdf")->assertOk();
    }

    public function test_alternatif_kurang_dari_dua_ditolak(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->post('/perhitungan', ['judul' => 'x', 'jenis' => 'lahan', 'wilayah_id' => 1])->assertSessionHasErrors('hitung');
        $this->assertSame(0, Perhitungan::count());
    }

    public function test_halaman_admin_perhitungan_tampil(): void
    {
        $u = $this->admin();
        foreach (['/dashboard', '/kriteria', '/penilaian', '/perhitungan', '/peringkat'] as $url) {
            $this->actingAs($u)->get($url)->assertOk();
        }
    }

    public function test_peringkat_publik_tanpa_login(): void
    {
        $this->admin();
        $this->get('/prioritas')->assertOk();
        $this->get('/prioritas/pdf')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
