<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar barang di koperasi (dengan PENCARIAN & PAGINATION).
     */
    public function index(Request $request): View
    {
        // 1. Ambil keyword dari input form
        $keyword = $request->input('cari');

        // 2. Inisialisasi Query
        $query = Produk::query();

        // 3. Filter jika ada pencarian
        if ($keyword) {
            $query->where('nama_produk', 'like', "%{$keyword}%");
        }

        // 4. Eksekusi Query dengan Pagination (12 item per halaman)
        // Kita gunakan $query yang sudah difilter di atas
        $daftar_produk = $query->orderBy('nama_produk', 'asc')->paginate(12);

        // 5. Tambahkan parameter pencarian ke link pagination
        // Agar saat pindah halaman, hasil pencarian tidak reset
        $daftar_produk->appends(['cari' => $keyword]);
        
        return view('produk.index', [
            'daftar_produk' => $daftar_produk,
        ]);
    }

    public function create(): View
    {
        return view('produk.create');
    }

    /**
     * CREATE (Save): Menyimpan produk baru (Stok otomatis 0).
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi HANYA Nama dan Harga
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255|unique:produks',
            'harga' => 'required|numeric|min:0',
        ]);

        // 2. Paksa Stok jadi 0 (Stok awal wajib 0, restok via menu terpisah)
        $validated['stok'] = 0;

        // 3. Simpan
        Produk::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk baru ditambahkan. Silakan lakukan "Belanja Stok" untuk mengisi persediaan.');
    }

    public function edit(Produk $produk): View
    {
        return view('produk.edit', ['produk' => $produk]);
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        // PERBAIKAN: Kita HAPUS validasi 'stok' di sini
        // Karena stok dikelola lewat menu Restok, bukan edit manual.
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255', Rule::unique('produks')->ignore($produk->id)],
            'harga' => 'required|numeric|min:0',
        ]);

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        // Cek relasi (opsional, biar aman)
        // Pastikan Anda memiliki relasi 'pembelian' di model Produk jika menggunakan ini
        if (method_exists($produk, 'pembelian') && $produk->pembelian()->exists()) {
             return redirect()->route('produk.index')->with('error', 'Gagal hapus! Produk ini sudah ada riwayat transaksinya.');
        }

        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}