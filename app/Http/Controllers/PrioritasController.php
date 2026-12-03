<?php

namespace App\Http\Controllers;

use App\Models\Perhitungan;
use Barryvdh\DomPDF\Facade\Pdf;

/** Peringkat prioritas untuk pengunjung: hasil perhitungan terbaru, hanya peringkat dan nilai V. */
class PrioritasController extends Controller
{
    private function data(): array
    {
        $p = Perhitungan::latest()->first();

        return [
            'p' => $p, 'hasil' => $p?->hasil()->with('aset.wilayah')->get() ?? collect(),
            'bobot' => $p?->bobot()->with('kriteria')->orderBy('kriteria_id')->get() ?? collect(),
        ];
    }

    public function index() { return view('prioritas', $this->data()); }

    public function pdf() { return Pdf::loadView('prioritas-pdf', $this->data())->setPaper('a4')->download('peringkat-prioritas-'.date('Ymd').'.pdf'); }
}
