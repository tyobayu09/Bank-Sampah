<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB; 
use App\Models\Siswa;
use App\Models\JenisSampah;
use App\Models\Transaksi;
use Exception; 

class TransaksiController extends Controller
{
    /**
     * READ: Menampilkan form transaksi dan riwayat.
     */
    public function index(): View
    {
        $daftarSiswa = Siswa::orderBy('nama_siswa', 'asc')->get();
        $daftarJenisSampah = JenisSampah::orderBy('nama_jenis', 'asc')->get();

        // Ambil data untuk tabel riwayat
        $riwayatTransaksi = Transaksi::with(['siswa', 'jenisSampah'])
                                    ->latest()
                                    ->take(10)
                                    ->get();

        return view('transaksi-sampah.index', [
            'daftar_siswa' => $daftarSiswa,
            'daftar_jenis_sampah' => $daftarJenisSampah,
            'riwayat_transaksi' => $riwayatTransaksi,
        ]);
    }

    /**
     * CREATE: Menyimpan transaksi baru (Multi-Item & Update Stok).
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_sampah_id' => 'required|array',
            'jenis_sampah_id.*' => 'exists:jenis_sampah,id',
            'berat' => 'required|array',
            'berat.*' => 'numeric|min:0.1',
        ]);

        DB::beginTransaction();
        try {
            $siswa = Siswa::findOrFail($request->siswa_id);
            $totalPenambahanSaldo = 0;
            $countItems = count($request->jenis_sampah_id);

            // 2. Looping setiap item sampah
            for ($i = 0; $i < $countItems; $i++) {
                $jenisId = $request->jenis_sampah_id[$i];
                $berat = $request->berat[$i];

                if (!$berat || $berat <= 0) continue;

                // Ambil data jenis sampah
                $jenisSampah = JenisSampah::findOrFail($jenisId);
                $totalHarga = $berat * $jenisSampah->harga_per_kg;

                // A. Simpan Transaksi
                Transaksi::create([
                    'siswa_id' => $siswa->id,
                    'jenis_sampah_id' => $jenisId,
                    'berat' => $berat,
                    'total_harga' => $totalHarga,
                ]);

                // B. UPDATE STOK GUDANG (Fitur Baru)
                // Menambahkan berat sampah yang masuk ke total stok
                $jenisSampah->increment('total_berat', $berat);

                // Hitung total saldo untuk siswa
                $totalPenambahanSaldo += $totalHarga;
            }

            // 3. Update Saldo Siswa
            if ($totalPenambahanSaldo > 0) {
                $siswa->increment('saldo', $totalPenambahanSaldo);
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Berhasil menyimpan ' . $countItems . ' jenis sampah dan stok gudang diperbarui.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * EDIT: Menampilkan form edit transaksi.
     */
    public function edit(Transaksi $transaksi): View
    {
        $daftarJenisSampah = JenisSampah::orderBy('nama_jenis', 'asc')->get();
        
        return view('transaksi-sampah.edit', [
            'transaksi' => $transaksi,
            'daftar_jenis_sampah' => $daftarJenisSampah
        ]);
    }

    /**
     * UPDATE: Memperbarui transaksi (Saldo & Stok disesuaikan).
     */
    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat' => 'required|numeric|min:0.1',
        ]);

        DB::beginTransaction();
        try {
            $siswa = $transaksi->siswa;
            $jenisSampahLama = $transaksi->jenisSampah;

            // 1. ROLLBACK DATA LAMA
            // Kurangi saldo siswa
            $siswa->decrement('saldo', $transaksi->total_harga);
            // Kurangi stok gudang (karena data ini mau diganti)
            $jenisSampahLama->decrement('total_berat', $transaksi->berat);

            // 2. SIAPKAN DATA BARU
            $jenisSampahBaru = JenisSampah::findOrFail($request->jenis_sampah_id);
            $totalHargaBaru = $request->berat * $jenisSampahBaru->harga_per_kg;

            // 3. UPDATE TRANSAKSI
            $transaksi->update([
                'jenis_sampah_id' => $request->jenis_sampah_id,
                'berat' => $request->berat,
                'total_harga' => $totalHargaBaru,
            ]);

            // 4. TERAPKAN DATA BARU
            // Tambah saldo siswa
            $siswa->increment('saldo', $totalHargaBaru);
            // Tambah stok gudang
            $jenisSampahBaru->increment('total_berat', $request->berat);

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi diperbarui. Saldo dan Stok disesuaikan.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * DELETE: Menghapus transaksi (Saldo & Stok dikembalikan).
     */
    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $siswa = $transaksi->siswa;
            $jenisSampah = $transaksi->jenisSampah;

            // 1. Tarik kembali saldo dari siswa
            $siswa->decrement('saldo', $transaksi->total_harga);

            // 2. Kurangi stok gudang (karena barangnya dianggap batal masuk)
            if ($jenisSampah) {
                $jenisSampah->decrement('total_berat', $transaksi->berat);
            }

            // 3. Hapus data transaksi
            $transaksi->delete();

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi dihapus. Saldo dan Stok dikurangi kembali.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}