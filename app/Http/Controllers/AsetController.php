<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsetController extends Controller
{
    public function index(Request $r)
    {
        $items = Aset::with('wilayah')
            ->when($r->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($r->status, fn ($q, $v) => $q->where('status_utilisasi', $v))
            ->when($r->wilayah_id, fn ($q, $v) => $q->where('wilayah_id', $v))
            ->orderBy('kode_aset')->get();

        return view('aset.index', ['items' => $items, 'wilayah' => Wilayah::orderBy('nama_wilayah')->get()]);
    }

    public function create() { return view('aset.form', ['aset' => new Aset(['jenis' => 'gedung', 'status_utilisasi' => 'kosong']), 'wilayah' => Wilayah::orderBy('nama_wilayah')->get()]); }

    public function store(Request $r)
    {
        $aset = Aset::create($this->data($r));
        $this->simpanGambar($r, $aset);

        return redirect()->route('aset.index')->with('ok', 'Aset ditambahkan.');
    }

    public function show(Aset $aset) { return view('aset.show', ['aset' => $aset->load('wilayah')]); }

    public function edit(Aset $aset) { return view('aset.form', ['aset' => $aset, 'wilayah' => Wilayah::orderBy('nama_wilayah')->get()]); }

    public function update(Request $r, Aset $aset)
    {
        $aset->update($this->data($r, $aset));
        $aset->gambar()->whereIn('id', $r->input('hapus_gambar', []))->get()->each(function ($g) {
            @unlink(public_path($g->path));
            $g->delete();
        });
        $this->simpanGambar($r, $aset);

        return redirect()->route('aset.index')->with('ok', 'Aset diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete(); // soft delete: riwayat perhitungan tetap utuh

        return redirect()->route('aset.index')->with('ok', 'Aset dihapus.');
    }

    private function simpanGambar(Request $r, Aset $aset): void
    {
        foreach ($r->file('gambar', []) as $f) {
            $nama = uniqid().'.'.$f->extension();
            $f->move(public_path('uploads/aset'), $nama);
            $aset->gambar()->create(['path' => 'uploads/aset/'.$nama]);
        }
    }

    private function data(Request $r, ?Aset $aset = null): array
    {
        $d = $r->validate([
            'wilayah_id' => 'required|exists:wilayah,id',
            'kode_aset' => ['required', 'string', 'max:50', Rule::unique('aset', 'kode_aset')->ignore($aset?->id)],
            'nama_aset' => 'required|string|max:255',
            'jenis' => 'required|in:gedung,lahan',
            'alamat' => 'nullable|string|max:255',
            'luas_tanah' => 'required|numeric|min:0',
            'luas_gedung' => 'nullable|numeric|min:0',
            'space_idle_gedung' => 'nullable|numeric|min:0',
            'luas_lahan_idle' => 'nullable|numeric|min:0',
            'lebar_jalan' => 'required|numeric|gt:0', // C2; > 0 mencegah pembagian nol
            'status_utilisasi' => 'required|in:kosong,sebagian,terpakai',
            'potensi_pengembangan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'gambar.*' => 'image|max:4096',
            'hapus_gambar.*' => 'integer',
            'status_tanah' => 'nullable|string|max:255', 'penggunaan_saat_ini' => 'nullable|string|max:255',
            'peruntukan' => 'nullable|string|max:255', 'properti_sekitar' => 'nullable|string|max:255',
            'jarak_pusat_kota' => 'nullable|string|max:255', 'bentuk_lahan' => 'nullable|string|max:255',
            'lebar_lahan' => 'nullable|string|max:255', 'kedalaman_lahan' => 'nullable|string|max:255',
            'kondisi_lahan' => 'nullable|string|max:255', 'titik_koordinat' => 'nullable|string|max:255',
            'fasilitas' => 'nullable|string|max:255',
        ]);
        unset($d['gambar'], $d['hapus_gambar']);
        foreach (['luas_gedung', 'space_idle_gedung', 'luas_lahan_idle'] as $k) {
            $d[$k] = $d[$k] ?? 0;
        }
        $gedung = $d['jenis'] === 'gedung';
        $idle = $gedung ? $d['space_idle_gedung'] : $d['luas_lahan_idle'];
        $batas = $gedung ? $d['luas_gedung'] : $d['luas_tanah'];
        $field = $gedung ? 'space_idle_gedung' : 'luas_lahan_idle';
        if ($d['status_utilisasi'] !== 'terpakai' && $idle <= 0) {
            back()->withInput()->withErrors([$field => 'Luas idle harus lebih dari 0 untuk status kosong/sebagian.'])->throwResponse();
        }
        if ($idle > $batas) {
            back()->withInput()->withErrors([$field => 'Luas idle tidak boleh melebihi luas '.($gedung ? 'gedung' : 'tanah').'.'])->throwResponse();
        }

        return $d;
    }
}
