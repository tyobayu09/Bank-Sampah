<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Produk;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Exception;

class KoperasiController extends Controller
{
    /**
     * Menampilkan halaman POS Koperasi.
     */
    public function index(): View
    {
        $daftarSiswa = Siswa::orderBy('nama_siswa', 'asc')->get();
        $daftarProduk = Produk::where('stok', '>', 0)->orderBy('nama_produk', 'asc')->get();

        return view('koperasi.index', [
            'daftar_siswa' => $daftarSiswa,
            'daftar_produk' => $daftarProduk,
        ]);
    }

    /**
     * Memproses pembelian.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $siswa = Siswa::findOrFail($request->siswa_id);
            $produk = Produk::findOrFail($request->produk_id);
            $jumlahBeli = $request->jumlah;

            // Cek stok
            if ($produk->stok < $jumlahBeli) {
                return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
            }

            $totalHarga = $produk->harga * $jumlahBeli;

            // Cek saldo siswa
            if ((float) $siswa->saldo < $totalHarga) {
                return redirect()->back()->with('error', 'Saldo siswa tidak mencukupi.');
            }

            // 1. Kurangi saldo siswa
            $siswa->decrement('saldo', $totalHarga);

            // 2. Kurangi stok produk
            $produk->decrement('stok', $jumlahBeli);

            // 3. Catat di tabel pembelian
            Pembelian::create([
                'siswa_id' => $siswa->id,
                'produk_id' => $produk->id,
                'jumlah' => $jumlahBeli,
                'total_harga' => $totalHarga,
            ]);

            DB::commit();
            return redirect()->route('koperasi.index')->with('success', 'Pembelian berhasil.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}