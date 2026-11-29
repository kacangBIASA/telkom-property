<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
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
        if ($wilayah->aset()->exists()) {
            return back()->withErrors(['hapus' => 'Wilayah masih memiliki aset.']);
        }
        $wilayah->delete();

        return back()->with('ok', 'Wilayah dihapus.');
    }

    private function data(Request $r): array
    {
        return $r->validate(['nama_wilayah' => 'required|string|max:255', 'kabupaten' => 'required|string|max:255']);
    }
}
