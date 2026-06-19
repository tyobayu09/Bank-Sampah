<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiswaLoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.siswa-login');
    }

    public function login(Request $request): RedirectResponse
    {
        // 1. Validasi input (Ganti NISN jadi Nama Siswa)
        $request->validate([
            'nama_siswa' => 'required|string', 
            'password'   => 'required|string',
        ]);

        // 2. Cari siswa berdasarkan Nama Lengkap
        $siswa = Siswa::where('nama_siswa', $request->nama_siswa)->first();

        // 3. Cek Password (Password yang diinput adalah NISN)
        // Di database, password tersimpan sebagai Hash(NISN)
        if ($siswa && Hash::check($request->password, $siswa->password)) {
            
            Auth::guard('siswa')->login($siswa, $request->boolean('remember'));
            $request->session()->regenerate();
            
            return redirect()->intended(route('siswa.home'));
        }

        // 4. Jika gagal
        return back()->withErrors([
            'nama_siswa' => 'Nama atau Password (NISN) salah.',
        ])->onlyInput('nama_siswa');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}