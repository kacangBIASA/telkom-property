<?php

namespace App\Http\Controllers;

use App\Models\Perhitungan;
use Illuminate\Http\Request;

class PeringkatController extends Controller
{
    public function index(Request $r)
    {
        $semua = Perhitungan::latest()->get();
        $p = $r->id ? Perhitungan::find($r->id) : $semua->first();

        return view('peringkat', ['semua' => $semua, 'p' => $p, 'hasil' => $p?->hasil()->with('aset.wilayah')->get() ?? collect()]);
    }
}
