<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RestokProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class RestokController extends Controller
{
    // ... (method index biarkan tetap sama seperti kodemu sebelumnya) ...
    public function index(Request $request): View
    {
        $query = RestokProduk::with('produk');
        $keyword = $request->input('cari');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->whereHas('produk', function($subQ) use ($keyword) {
                    $subQ->where('nama_produk', 'LIKE', "%{$keyword}%");
                })
                ->orWhere('tanggal_belanja', 'LIKE', "%{$keyword}%");
            });
        }

        $riwayat = $query->orderBy('tanggal_belanja', 'desc')->paginate(10);
        $riwayat->appends(['cari' => $keyword]);
        $riwayat = $query->orderBy('tanggal_belanja', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->paginate(10);

        return view('restok.index', [
            'riwayat' => $riwayat,
            'keyword' => $keyword
        ]);
    }

    /**
     * Menampilkan form tambah stok dengan fitur PENCARIAN PRODUK.
     */
    public function create(Request $request): View
    {
        // 1. Ambil kata kunci pencarian produk (misal: nama produk yang ingin direstok)
        $searchProduk = $request->input('cari_produk');

        // 2. Mulai query Produk
        $query = Produk::query();

        // 3. Jika ada pencarian, filter berdasarkan nama produk atau kode (opsional)
        if ($searchProduk) {
            $query->where('nama_produk', 'LIKE', "%{$searchProduk}%");
            // Opsional: tambahkan pencarian kode jika ada kolom kode_produk
            // ->orWhere('kode_produk', 'LIKE', "%{$searchProduk}%");
        }

        // 4. Ambil data (urutkan agar rapi)
        $produks = $query->orderBy('nama_produk', 'asc')->get();

        // 5. Kembalikan ke view dengan membawa data produk dan keyword pencarian
        return view('restok.create', [
            'produks' => $produks,
            'cari_produk' => $searchProduk
        ]);
    }

    // ... (method store biarkan tetap sama) ...
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'harga_beli_satuan' => 'required|numeric|min:0',
            'tanggal_belanja' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            $total = $request->jumlah * $request->harga_beli_satuan;

            RestokProduk::create([
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah,
                'harga_beli_satuan' => $request->harga_beli_satuan,
                'total_pengeluaran' => $total,
                'tanggal_belanja' => $request->tanggal_belanja,
            ]);

            $produk = Produk::find($request->produk_id);
            $produk->increment('stok', $request->jumlah);
        });

        return redirect()->route('restok.index')->with('success', 'Stok berhasil dibeli dan ditambahkan.');
    }
}