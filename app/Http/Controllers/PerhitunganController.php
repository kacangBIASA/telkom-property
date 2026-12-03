<?php

namespace App\Http\Controllers;

use App\Models\Perhitungan;
use App\Models\Wilayah;
use App\Services\PerhitunganService;
use DomainException;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerhitunganController extends Controller
{
    public function __construct(private PerhitunganService $svc) {}

    public function index(Request $r)
    {
        $alt = $this->svc->alternatif($r->jenis, $r->wilayah_id ? (int) $r->wilayah_id : null);

        return view('perhitungan.index', [
            'alt' => $alt, 'belum' => $this->svc->belumLengkap($alt), 'masalah' => $this->svc->masalah($alt),
            'wilayah' => Wilayah::orderBy('nama_wilayah')->get(), 'riwayat' => Perhitungan::with('wilayah')->latest()->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['judul' => 'required|string|max:255', 'jenis' => 'nullable|in:gedung,lahan', 'wilayah_id' => 'nullable|exists:wilayah,id']);
        try {
            $p = $this->svc->jalankan($r->user()->id, $d['judul'], $d['jenis'] ?? null, $d['wilayah_id'] ?? null);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['hitung' => $e->getMessage()]);
        }

        return redirect()->route('perhitungan.show', $p)->with('ok', 'Perhitungan selesai.');
    }

    public function show(Perhitungan $perhitungan) { return view('perhitungan.show', $this->detail($perhitungan)); }

    public function pdf(Perhitungan $perhitungan)
    {
        return Pdf::loadView('perhitungan.pdf', $this->detail($perhitungan))->stream('peringkat-'.$perhitungan->id.'.pdf');
    }

    public function destroy(Perhitungan $perhitungan)
    {
        $perhitungan->delete();

        return redirect()->route('perhitungan.index')->with('ok', 'Riwayat dihapus.');
    }

    private function detail(Perhitungan $p): array
    {
        $p->load('wilayah', 'bobot.kriteria', 'detail.aset', 'detail.kriteria', 'hasil.aset');

        return ['p' => $p, 'bobot' => $p->bobot, 'hasil' => $p->hasil, 'asetList' => $p->hasil->pluck('aset'), 'detail' => $p->detail->groupBy('aset_id')];
    }
}
