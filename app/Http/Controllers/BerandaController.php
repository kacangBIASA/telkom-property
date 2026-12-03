<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Perhitungan;

class BerandaController extends Controller
{
    public function index()
    {
        $aset = Aset::all();
        $p = Perhitungan::latest()->first();

        return view('beranda', [
            'total' => $aset->count(), 'idle' => $aset->where('status_utilisasi', '!=', 'terpakai')->count(),
            'kosong' => $aset->where('status_utilisasi', 'kosong')->count(),
            'sebagian' => $aset->where('status_utilisasi', 'sebagian')->count(),
            'luasIdle' => $aset->where('status_utilisasi', '!=', 'terpakai')->sum('luas_idle'),
            'p' => $p,
            'top' => $p?->hasil()->with('aset')->limit(3)->get() ?? collect(),
        ]);
    }
}
