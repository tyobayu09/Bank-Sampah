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

class PenarikanController extends Controller
{
    public function create(): View
{
    $daftar_siswa = Siswa::orderBy('nama_siswa', 'asc')->get();
    
    $daftar_produk = Produk::where('stok', '>', 0)
        ->orderBy('nama_produk', 'asc')
        ->get();

    // TAMBAHAN: Ambil 5 transaksi terakhir beserta relasinya
    $riwayat = Pembelian::with(['siswa', 'produk'])
        ->latest() // Urutkan dari yang terbaru
        ->paginate(5); // Batasi 5 per halaman
        
    return view('penarikan.create', compact('daftar_siswa', 'daftar_produk', 'riwayat'));
}

    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input (PERBAIKAN DISINI)
        // Kita hapus 'size:produk_id' yang menyebabkan error
        $request->validate([
            'siswa_id'      => 'required|exists:siswa,id',
            'produk_id'     => 'required|array|min:1',
            'produk_id.*'   => 'exists:produks,id',
            'jumlah'        => 'required|array', 
            'jumlah.*'      => 'integer|min:1',
        ], [
            'siswa_id.required' => 'Data siswa wajib dipilih.',
            'produk_id.required' => 'Keranjang belanja tidak boleh kosong.',
            'jumlah.min' => 'Jumlah barang minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                $siswa = Siswa::findOrFail($request->siswa_id);
                $totalTagihan = 0;
                $itemsToProcess = [];

                // 2. Loop Data
                foreach ($request->produk_id as $key => $produkId) {
                    // Ambil jumlah berdasarkan index key yang sama (Safe way)
                    // Menggunakan ?? 0 untuk mencegah error jika key tidak ada
                    $qty = (int) ($request->jumlah[$key] ?? 0);

                    if ($qty <= 0) continue;

                    // lockForUpdate mencegah stok minus jika transaksi bersamaan
                    $produk = Produk::lockForUpdate()->find($produkId);

                    if (!$produk) {
                        throw new Exception("Produk tidak ditemukan.");
                    }

                    // Cek Stok
                    if ($produk->stok < $qty) {
                        throw new Exception("Stok '{$produk->nama_produk}' kurang. Sisa: {$produk->stok}, Diminta: {$qty}.");
                    }

                    $subtotal = $produk->harga * $qty;
                    $totalTagihan += $subtotal;

                    $itemsToProcess[] = [
                        'produk'   => $produk,
                        'qty'      => $qty,
                        'subtotal' => $subtotal
                    ];
                }

                // 3. Cek Saldo Siswa
                if ($siswa->saldo < $totalTagihan) {
                    throw new Exception(
                        "Saldo siswa tidak cukup. Saldo: Rp " . number_format($siswa->saldo, 0, ',', '.') . 
                        ", Total Belanja: Rp " . number_format($totalTagihan, 0, ',', '.')
                    );
                }

                // 4. Simpan Transaksi
                foreach ($itemsToProcess as $item) {
                    Pembelian::create([
                        'siswa_id'    => $siswa->id,
                        'produk_id'   => $item['produk']->id,
                        'jumlah'      => $item['qty'],
                        'total_harga' => $item['subtotal'],
                    ]);

                    $item['produk']->decrement('stok', $item['qty']);
                }

                // 5. Potong Saldo
                if ($totalTagihan > 0) {
                    $siswa->decrement('saldo', $totalTagihan);
                }
            });

            return redirect()
                ->route('penarikan.create')
                ->with('success', 'Transaksi Berhasil!');

        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}