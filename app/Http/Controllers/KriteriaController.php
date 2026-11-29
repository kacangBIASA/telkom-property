<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index() { return view('kriteria', ['items' => Kriteria::orderBy('kode')->get()]); }

    public function update(Request $r, Kriteria $kriteria)
    {
        $kriteria->update($r->validate(['tipe' => 'required|in:benefit,cost']));

        return back()->with('ok', 'Kriteria diperbarui.');
    }
}
