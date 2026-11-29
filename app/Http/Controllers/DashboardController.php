<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Perhitungan;

class DashboardController extends Controller
{
    public function index()
    {
        $aset = Aset::with('wilayah')->get();
        $idle = $aset->where('status_utilisasi', '!=', 'terpakai');
        $total = $aset->sum(fn ($a) => $a->jenis === 'gedung' ? $a->luas_gedung : $a->luas_tanah);
        $luasIdle = $idle->sum('luas_idle');
        $perAset = $aset->sortByDesc('persen_idle')->values()->map(fn ($a) => ['nama' => $a->nama_aset, 'persen' => round($a->persen_idle, 1)]);
        $terbaru = Perhitungan::latest()->first();

        return view('dashboard', [
            'totalAset' => $aset->count(), 'jumlahIdle' => $idle->count(), 'luasIdle' => $luasIdle,
            'persenIdle' => $total > 0 ? $luasIdle / $total * 100 : 0, 'perAset' => $perAset,
            'terbaru' => $terbaru, 'top' => $terbaru?->hasil()->with('aset')->limit(5)->get() ?? collect(),
        ]);
    }
}
