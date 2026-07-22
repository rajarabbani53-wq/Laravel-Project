<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // Memproses data form login
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba mencocokkan dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Jika sukses mencocokkan dengan database, arahkan langsung ke halaman /dashboard
if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    return redirect()->to('/dashboard')->with('success', 'Selamat datang di Dashboard!');
}
        }

        // Jika gagal, kembalikan dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Fitur Keluar / Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}