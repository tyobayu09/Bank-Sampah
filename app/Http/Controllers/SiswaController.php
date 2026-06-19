<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SiswaController extends Controller
{
    /**
     * READ: Menampilkan daftar siswa (dengan PENCARIAN & PAGINATION).
     */
    public function index(Request $request): View
    {
        $keyword = $request->input('cari');

        $query = Siswa::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama_siswa', 'like', "%{$keyword}%")
                  ->orWhere('nisn', 'like', "%{$keyword}%")
                  ->orWhere('kelas', 'like', "%{$keyword}%")
                  ->orWhere('nama_sekolah', 'like', "%{$keyword}%");
            });
        }

        $daftarSiswa = $query->orderBy('nama_siswa', 'asc')->paginate(10)->withQueryString();
        
        return view('manajemen-siswa.index', [
            'siswa' => $daftarSiswa,
            'keyword' => $keyword
        ]);
    }

    /**
     * CREATE (Form): Menampilkan form tambah siswa
     */
    public function create(): View
    {
        return view('manajemen-siswa.create');
    }

    /**
     * CREATE (Save): Menyimpan data baru
     */
   public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nisn' => 'required|numeric|unique:siswa,nisn',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required|string|max:100',
            'nama_sekolah' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string|max:255',
            'foto' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
        ]);

        $validated['username'] = $validated['nama_siswa'];

        // Password Default = Tanggal Lahir (ddmmyyyy)
        $passwordTanggal = Carbon::parse($validated['tanggal_lahir'])->format('dmY');
        $validated['password'] = Hash::make($passwordTanggal);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_siswa', 'public');
            $validated['foto'] = $path;
        }

        Siswa::create($validated);

        return redirect()->route('siswa.index')
               ->with('success', 'Siswa berhasil ditambahkan. Password default: Tanggal Lahir (ddmmyyyy).');
    }

    /**
     * UPDATE (Form): Menampilkan form edit siswa
     */
    public function edit(Siswa $siswa): View
    {
        return view('manajemen-siswa.edit', [
            'siswa' => $siswa
        ]);
    }

    /**
     * UPDATE (Save): Memperbarui data siswa
     */
   public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nisn' => ['required', 'numeric', Rule::unique('siswa')->ignore($siswa->id)],
            'tanggal_lahir' => 'required|date', // Validasi Tanggal Lahir
            'kelas' => 'required|string|max:100',
            'nama_sekolah' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string|max:255',
            'foto' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
        ]);

        // Update Username jika Nama berubah
        if ($request->nama_siswa != $siswa->nama_siswa) {
            $validated['username'] = $request->nama_siswa;
        }

        // LOGIKA: Jika Tanggal Lahir berubah, Update Password
        if ($request->tanggal_lahir != $siswa->tanggal_lahir) {
            $passwordTanggal = Carbon::parse($request->tanggal_lahir)->format('dmY');
            $validated['password'] = Hash::make($passwordTanggal);
        }

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $path = $request->file('foto')->store('foto_siswa', 'public');
            $validated['foto'] = $path;
        }
        
        $siswa->update($validated);
        // Pesan sukses disesuaikan agar admin tahu password mungkin berubah
        return redirect()->route('siswa.index')->with('success', 'Data diperbarui. Jika Tanggal Lahir diubah, Password telah direset.');
    }

    /**
     * DELETE: Menghapus data siswa
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}