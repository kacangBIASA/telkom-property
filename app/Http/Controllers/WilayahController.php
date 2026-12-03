<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\Perhitungan;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index() { return view('wilayah', ['items' => Wilayah::withCount('aset')->orderBy('nama_wilayah')->get()]); }

    public function store(Request $r)
    {
        Wilayah::create($this->data($r));

        return back()->with('ok', 'Wilayah ditambahkan.');
    }

    public function update(Request $r, Wilayah $wilayah)
    {
        $wilayah->update($this->data($r));

        return back()->with('ok', 'Wilayah diperbarui.');
    }

       public function destroy(Wilayah $wilayah)
    {
        // Aset yang di-soft-delete dan riwayat perhitungan tetap merujuk wilayah (foreign key).
        if ($wilayah->aset()->withTrashed()->exists() || Perhitungan::where('filter_wilayah_id', $wilayah->id)->exists()) {
            return back()->withErrors(['hapus' => 'Wilayah masih dipakai data aset (termasuk yang sudah dihapus) atau riwayat perhitungan.']);
        }
        $wilayah->delete();

        return back()->with('ok', 'Wilayah dihapus.');
    }

    private function data(Request $r): array
    {
        return $r->validate(['nama_wilayah' => 'required|string|max:255', 'kabupaten' => 'required|string|max:255']);
    }
}
