<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->peran === 'admin'
                ? redirect()->route('admin.dasbor')
                : redirect()->route('petugas.beranda');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:100'],
        ], [
            'id.required' => 'Nama pengguna wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $idBersih = trim($validated['id']);
        $throttleKey = Str::lower($idBersih).'|'.$request->ip();

        // Maksimal 5 kali gagal per akun dan 30 kali gagal per IP dalam 60 detik. Login yang berhasil tidak
        // dihitung, karena banyak petugas bisa berbagi satu IP.
        $throttleKeyIp = 'login-ip|'.$request->ip();

        foreach ([$throttleKey => 5, $throttleKeyIp => 30] as $kunci => $batas) {
            if (RateLimiter::tooManyAttempts($kunci, $batas)) {
                $detik = RateLimiter::availableIn($kunci);

                return back()->withErrors([
                    'id' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik.",
                ])->onlyInput('id');
            }
        }

        // 1. Cari user aktif berdasarkan ID
        $pengguna = Pengguna::where('id', $idBersih)
            ->where('aktif', true)
            ->first();

        // 2. Cocokkan password memakai method dari model Pengguna
        if ($pengguna && $pengguna->cocokKataSandi($validated['password'])) {
            RateLimiter::clear($throttleKey);

            Auth::login($pengguna);
            $request->session()->regenerate();

            if ($pengguna->peran === 'admin') {
                return redirect()->intended(route('admin.dasbor'));
            }

            return redirect()->intended(route('petugas.beranda'));
        }

        // Catat percobaan gagal selama 60 detik
        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($throttleKeyIp, 60);

        return back()->withErrors([
            'id' => 'Nama pengguna salah, kata sandi tidak cocok, atau akun nonaktif.',
        ])->onlyInput('id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
