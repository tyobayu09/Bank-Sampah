<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input (Hapus validasi 'login_as')
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');
        $input = $request->identifier;

        // ---------------------------------------------------------
        // PERCOBAAN 1: LOGIN SEBAGAI SISWA (Cek NISN)
        // ---------------------------------------------------------
        // Kita asumsikan input adalah NISN
        if (Auth::guard('siswa')->attempt(['nisn' => $input, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('siswa.home'));
        }

        // ---------------------------------------------------------
        // PERCOBAAN 2: LOGIN SEBAGAI ADMIN (Cek Email)
        // ---------------------------------------------------------
        // Jika gagal sebagai siswa, kita asumsikan input adalah Email Admin
        if (Auth::guard('web')->attempt(['email' => $input, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // ---------------------------------------------------------
        // JIKA SEMUA GAGAL
        // ---------------------------------------------------------
        return back()->withErrors([
            'identifier' => 'Login gagal. Periksa NISN/Email dan Password Anda.',
        ])->onlyInput('identifier');
    }
    public function destroy(Request $request): RedirectResponse
    {
        // Cek guard mana yang sedang login untuk logout yang tepat
        if (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}