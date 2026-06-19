<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\PenjualanSampah; 
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class JenisSampahController extends Controller
{
    /**
     * READ: Menampilkan daftar jenis sampah dengan fitur pencarian.
     */
    public function index(Request $request): View
    {
        // 1. Ambil Query Dasar
        $query = JenisSampah::query();

        // 2. Jika ada pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_jenis', 'like', '%' . $request->search . '%');
        }

        // 3. Ambil data (Pagination 8 per halaman)
        $daftarSampah = $query->orderBy('nama_jenis', 'asc')->paginate(8);
        
        // Agar parameter pencarian tidak hilang saat pindah halaman
        $daftarSampah->appends($request->all());

        return view('jenis-sampah.index', [
            'daftar_sampah' => $daftarSampah,
        ]);
    }

    /**
     * CREATE (Form): Menampilkan form tambah baru.
     */
    public function create(): View
    {
        return view('jenis-sampah.create');
    }

    /**
     * CREATE (Save): Menyimpan data baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255|unique:jenis_sampah',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        // Default total_berat otomatis 0 dari migrasi database
        JenisSampah::create($validated);

        return redirect()->route('jenis-sampah.index')->with('success', 'Jenis sampah baru berhasil ditambahkan.');
    }

    /**
     * UPDATE (Form): Menampilkan form edit.
     */
    public function edit(JenisSampah $jenisSampah): View
    {
        return view('jenis-sampah.edit', ['sampah' => $jenisSampah]);
    }

    /**
     * UPDATE (Save): Memperbarui data.
     */
    public function update(Request $request, JenisSampah $jenisSampah): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:255',
                Rule::unique('jenis_sampah')->ignore($jenisSampah->id),
            ],
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('jenis-sampah.index')->with('success', 'Data sampah berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data.
     */
    public function destroy(JenisSampah $jenisSampah): RedirectResponse
    {
        // CEK RELASI: Jangan hapus jika sudah ada transaksi siswa
        if ($jenisSampah->transaksi()->count() > 0) {
            return redirect()->route('jenis-sampah.index')
                ->with('error', 'Gagal! Jenis sampah ini tidak bisa dihapus karena ada di riwayat transaksi siswa.');
        }

        // CEK RELASI: Jangan hapus jika sudah ada riwayat penjualan ke pengepul
        if ($jenisSampah->penjualan()->count() > 0) {
            return redirect()->route('jenis-sampah.index')
                ->with('error', 'Gagal! Jenis sampah ini tidak bisa dihapus karena ada di riwayat penjualan pengepul.');
        }

        $jenisSampah->delete();
        
        return redirect()->route('jenis-sampah.index')->with('success', 'Jenis sampah berhasil dihapus.');
    }
}