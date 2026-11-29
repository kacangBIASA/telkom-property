<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form() { return view('login'); }

    public function login(Request $r)
    {
        $c = $r->validate(['username' => 'required|string', 'password' => 'required']);
        if (! Auth::attempt($c)) {
            return back()->withInput($r->only('username'))->withErrors(['username' => 'Username atau password salah']);
        }
        $r->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
