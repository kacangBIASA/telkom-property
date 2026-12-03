<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Kriteria;

class PenilaianController extends Controller
{
    // C1 dan C2 diturunkan dari data aset, jadi halaman ini hanya menampilkan matriks & kelengkapannya.
    public function index()
    {
        return view('penilaian', ['items' => Aset::alternatif()->with('wilayah')->orderBy('kode_aset')->get(), 'kriteria' => Kriteria::orderBy('kode')->get()]);
    }
}
