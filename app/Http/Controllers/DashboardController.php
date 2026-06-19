<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Transaksi;
use App\Models\JenisSampah;
use App\Models\PenjualanSampah; // <-- Model Pendapatan Sekolah
use App\Models\RestokProduk;    // <-- Model Pengeluaran Sekolah
use Illuminate\Http\Request;    // <-- Jangan lupa import Request
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================
        // 1. DATA KPI (KARTU ATAS)
        // ==========================
        
        // Total Siswa
        $totalSiswa = Siswa::count();

        // Kas Tunai Sekolah (Real Money)
        // Rumus: Uang dari Jual Sampah ke Pengepul - Uang beli stok barang (Restok)
        $kasMasuk = PenjualanSampah::sum('total_pendapatan');
        $kasKeluar = RestokProduk::sum('total_pengeluaran');
        $totalUangTunai = $kasMasuk - $kasKeluar; 

        // Total Berat di Gudang (Snapshot stok saat ini)
        $totalBerat = JenisSampah::sum('total_berat'); 

        // Transaksi Hari Ini
        $transaksiHariIni = Transaksi::whereDate('created_at', today())->count();


        // ==========================
        // 2. FILTER TANGGAL
        // ==========================
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');


        // ==========================
        // 3. DATA CHART & GRID (DINAMIS)
        // ==========================
        
        // Query Dasar: Mengambil data dari Transaksi dikelompokkan per Jenis Sampah
        $queryStatistik = Transaksi::select('jenis_sampah_id', DB::raw('SUM(berat) as total_berat'))
            ->groupBy('jenis_sampah_id')
            ->with('jenisSampah'); // Eager load relasi agar nama jenis muncul

        // Jika ada filter tanggal, tambahkan kondisi whereBetween
        if ($startDate && $endDate) {
            $queryStatistik->whereBetween('created_at', [
                $startDate . ' 00:00:00', 
                $endDate . ' 23:59:59'
            ]);
        }

        // Eksekusi Query
        $dataStatistik = $queryStatistik->get();

        // Mapping Data agar formatnya sesuai (menghandle jika jenisSampah null/terhapus)
        $stokGudang = $dataStatistik->map(function ($item) {
            $item->nama_jenis = $item->jenisSampah->nama_jenis ?? 'Tanpa Nama';
            return $item;
        });
        
        // Jika TIDAK ada filter, kita bisa opsi menampilkan semua jenis sampah (bukan cuma yang ada transaksinya)
        // Namun agar konsisten dengan Chart, kita pakai hasil query transaksi di atas.
        // Jika hasil kosong (belum ada transaksi), chart akan kosong.

        // Siapkan Data untuk Chart
        $chartLabels = $stokGudang->pluck('nama_jenis');
        $chartSeries = $stokGudang->pluck('total_berat');


        // ==========================
        // 4. RIWAYAT TERBARU
        // ==========================
        
        $recentQuery = Transaksi::with(['siswa', 'jenisSampah'])->latest();

        // Opsional: Jika ingin riwayat juga terfilter tanggal
        if ($startDate && $endDate) {
            $recentQuery->whereBetween('created_at', [
                $startDate . ' 00:00:00', 
                $endDate . ' 23:59:59'
            ]);
        }

        $recentTransaksi = $recentQuery->take(5)->get();


        // ==========================
        // 5. RETURN VIEW
        // ==========================
        return view('dashboard', [
            // KPI Global
            'totalSiswa' => $totalSiswa,
            'totalUangTunai' => $totalUangTunai,
            'totalBerat' => $totalBerat,
            'transaksiHariIni' => $transaksiHariIni,

            // Data Filtered (Chart & Grid)
            'stokGudang' => $stokGudang, 
            'chartLabels' => $chartLabels, 
            'chartSeries' => $chartSeries,

            // Riwayat
            'recentTransaksi' => $recentTransaksi,
        ]);
    }
}