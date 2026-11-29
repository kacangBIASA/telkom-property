<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit() { return view('profil'); }

        public function update(Request $r)
    {
        $r->user()->update($r->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users')->ignore($r->user()->id)],
        ], ['username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.']));

        return back()->with('ok', 'Profil diperbarui.');
    }

    public function password(Request $r)
    {
        $r->validate([
            'password_lama' => ['required', fn ($a, $v, $fail) => Hash::check($v, $r->user()->password) ?: $fail('Password lama salah.')],
            'password' => 'required|min:8|confirmed',
        ]);
        $r->user()->update(['password' => Hash::make($r->password)]);

        return back()->with('ok', 'Password diubah.');
    }
}
