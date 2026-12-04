<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ==========================================
    // 1. AREA LOGIN ADMIN & MEMBER & Clienb
    // ==========================================

    public function showLogin()
    {
        return view('auth.login');
    }

        public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Logika ketat: Email harus huruf kecil
        if (strtolower($request->email) !== $request->email) {
            return back()->withErrors([
                'login_error' => 'Format email harus menggunakan huruf kecil semua!',
            ])->onlyInput('email');
        }

        // 1. Coba Login sebagai Admin
        if (Auth::guard('admin')->attempt($credentials)) {
            Auth::guard('member')->logout();
            Auth::guard('client')->logout();
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }

        // 2. Coba Login sebagai Member
        if (Auth::guard('member')->attempt($credentials)) {
            Auth::guard('admin')->logout();
            Auth::guard('client')->logout();
            $request->session()->regenerate();
            return redirect()->intended('/member');
        }

        // 3. Coba Login sebagai Client (BARU DITAMBAHKAN)
        if (Auth::guard('client')->attempt($credentials)) {
            Auth::guard('admin')->logout();
            Auth::guard('member')->logout();
            $request->session()->regenerate();
            return redirect()->intended('/client');
        }

        // Kalau gagal semua (Email/Password salah)
        return back()->withErrors([
            'login_error' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // ==========================================
    // 2. PROSES LOGOUT (ADMIN, MEMBER & CLIENT)
    // ==========================================

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('member')->logout();
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function logoutClient(Request $request)
    {
        return $this->logout($request);
    }
}