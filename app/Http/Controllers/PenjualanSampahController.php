<?php

namespace App\Http\Controllers;

use App\Models\PenjualanSampah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PenjualanSampahController extends Controller
{
    /**
     * Halaman Utama Penjualan.
     */
    public function index(): View
    {
        $stokSiapJual = JenisSampah::where('total_berat', '>', 0)
                                   ->orderBy('nama_jenis', 'asc')
                                   ->get();

        $riwayatPenjualan = PenjualanSampah::with('jenisSampah')
                                           ->orderBy('tanggal_jual', 'desc')
                                           ->get();

        $totalPemasukan = $riwayatPenjualan->sum('total_pendapatan');

        return view('penjualan.index', [
            'stokSiapJual' => $stokSiapJual,
            'riwayatPenjualan' => $riwayatPenjualan,
            'totalPemasukan' => $totalPemasukan
        ]);
    }

    /**
     * FORM BULK: Menampilkan form jual banyak item sekaligus.
     */
    public function createBulk(Request $request): View|RedirectResponse
    {
        $ids = explode(',', $request->query('ids'));
        
        // Ambil data sampah berdasarkan ID yang dipilih
        $items = JenisSampah::whereIn('id', $ids)->where('total_berat', '>', 0)->get();

        if ($items->isEmpty()) {
            return redirect()->route('penjualan.index')->with('error', 'Tidak ada item valid yang dipilih.');
        }

        return view('penjualan.create-bulk', ['items' => $items]);
    }

    /**
     * STORE BULK: Menyimpan penjualan banyak item sekaligus.
     */
    public function storeBulk(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_pengepul' => 'required|string|max:255',
            'tanggal_jual' => 'required|date',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:jenis_sampah,id',
            'items.*.berat' => 'required|numeric|min:0.1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->items as $itemData) {
                $jenisSampah = JenisSampah::findOrFail($itemData['id']);
                $berat = $itemData['berat'];
                $harga = $itemData['harga'];

                // Validasi Stok
                if ($jenisSampah->total_berat < $berat) {
                    throw new \Exception("Stok '{$jenisSampah->nama_jenis}' tidak cukup! Sisa: {$jenisSampah->total_berat} kg.");
                }

                // 1. Kurangi Stok Gudang
                $jenisSampah->decrement('total_berat', $berat);

                // 2. Simpan Transaksi Penjualan
                PenjualanSampah::create([
                    'jenis_sampah_id' => $jenisSampah->id,
                    'nama_pengepul' => $request->nama_pengepul,
                    'tanggal_jual' => $request->tanggal_jual,
                    'berat' => $berat,
                    'harga_jual_per_kg' => $harga,
                    'total_pendapatan' => $berat * $harga,
                ]);
            }
        });

        return redirect()->route('penjualan.index')->with('success', 'Berhasil menjual ' . count($request->items) . ' jenis sampah.');
    }

    /**
     * Form Jual Satuan.
     */
    public function create(Request $request): View
    {
        $sampahId = $request->query('sampah_id');
        $sampah = JenisSampah::findOrFail($sampahId);

        return view('penjualan.create', ['sampah' => $sampah]);
    }

    /**
     * Store Jual Satuan.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'nama_pengepul' => 'required|string|max:255',
            'berat' => 'required|numeric|min:0.1',
            'harga_jual_per_kg' => 'required|numeric|min:0',
            'tanggal_jual' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            $jenisSampah = JenisSampah::findOrFail($request->jenis_sampah_id);

            if ($jenisSampah->total_berat < $request->berat) {
                throw new \Exception("Stok tidak cukup! Sisa: {$jenisSampah->total_berat} kg.");
            }

            $jenisSampah->decrement('total_berat', $request->berat);
            
            PenjualanSampah::create([
                'jenis_sampah_id' => $request->jenis_sampah_id,
                'nama_pengepul' => $request->nama_pengepul,
                'berat' => $request->berat,
                'harga_jual_per_kg' => $request->harga_jual_per_kg,
                'total_pendapatan' => $request->berat * $request->harga_jual_per_kg,
                'tanggal_jual' => $request->tanggal_jual,
            ]);
        });

        return redirect()->route('penjualan.index')->with('success', 'Berhasil menjual sampah.');
    }

    public function destroy(PenjualanSampah $penjualan): RedirectResponse
    {
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Data riwayat dihapus.');
    }
}