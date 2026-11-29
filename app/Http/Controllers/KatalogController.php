<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Perhitungan;
use App\Models\Wilayah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/** Halaman publik (tanpa login): katalog aset. Catatan internal (keterangan) tidak ditampilkan. */
class KatalogController extends Controller
{
        private function query(Request $r, bool $pakaiStatus = true)
    {
        return Aset::with('wilayah', 'gambar')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama_aset', 'like', "%$v%")->orWhere('alamat', 'like', "%$v%")))
            ->when($r->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($pakaiStatus ? $r->status : null, fn ($q, $v) => $q->where('status_utilisasi', $v))
            ->when($r->wilayah_id, fn ($q, $v) => $q->where('wilayah_id', $v))
            ->orderBy('nama_aset');
    }

        public function index(Request $r)
    {
        return view('katalog.index', [
            'items' => $this->query($r)->get(),
            'semua' => $this->query($r, false)->get(), // dasar angka pada tombol status
            'wilayah' => Wilayah::orderBy('nama_wilayah')->get(),
        ]);
    }

    public function show(Aset $aset)
    {
        $p = Perhitungan::latest()->first();
        $hasil = $p?->hasil()->where('aset_id', $aset->id)->first();

        return view('katalog.show', [
            'aset' => $aset->load('wilayah', 'gambar'),
            'p' => $p, 'hasil' => $hasil,
            'kriteria' => $p?->detail()->with('kriteria')->where('aset_id', $aset->id)->get() ?? collect(),
            'bobot' => $p?->bobot()->with('kriteria')->orderBy('kriteria_id')->get() ?? collect(),
            'lainnya' => Aset::alternatif()->where('wilayah_id', $aset->wilayah_id)->where('id', '!=', $aset->id)->with('wilayah')->inRandomOrder()->limit(3)->get(),
        ]);
    }

    public function pdfAset(Aset $aset)
    {
        return Pdf::loadView('katalog.pdf', ['items' => collect([$aset->load('wilayah')])])->setPaper('a4')->download('aset-'.str($aset->nama_aset)->slug().'.pdf');
    }

    public function pdfSemua(Request $r)
    {
        return Pdf::loadView('katalog.pdf', ['items' => $this->query($r)->get()])->setPaper('a4')->download('katalog-aset-'.date('Ymd').'.pdf');
    }
}
