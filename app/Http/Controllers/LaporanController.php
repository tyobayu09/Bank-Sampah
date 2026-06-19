<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Logika Query dipisah agar bisa dipakai untuk Web & Cetak
     */
    private function getQueryRiwayat($startDate, $endDate, $search)
    {
        // QUERY 1: Siswa Setor Sampah
        $q1 = DB::table('transaksi')
            ->select('transaksi.created_at', 'siswa.nama_siswa as pelaku', DB::raw("CONCAT('Setor: ', jenis_sampah.nama_jenis) as keterangan"), DB::raw("'masuk' as arus"), 'transaksi.total_harga as nominal')
            ->join('siswa', 'transaksi.siswa_id', '=', 'siswa.id')
            ->join('jenis_sampah', 'transaksi.jenis_sampah_id', '=', 'jenis_sampah.id');

        // QUERY 2: Siswa Belanja
        $q2 = DB::table('pembelians')
            ->select('pembelians.created_at', 'siswa.nama_siswa as pelaku', DB::raw("CONCAT('Beli: ', produks.nama_produk) as keterangan"), DB::raw("'keluar' as arus"), 'pembelians.total_harga as nominal')
            ->join('siswa', 'pembelians.siswa_id', '=', 'siswa.id')
            ->join('produks', 'pembelians.produk_id', '=', 'produks.id');

        // QUERY 3: Jual ke Pengepul
        $q3 = DB::table('penjualan_sampahs')
            ->select('penjualan_sampahs.created_at', DB::raw("CONCAT('Pengepul: ', nama_pengepul) as pelaku"), DB::raw("CONCAT('Jual Stok: ', jenis_sampah.nama_jenis) as keterangan"), DB::raw("'masuk_kas' as arus"), 'penjualan_sampahs.total_pendapatan as nominal')
            ->join('jenis_sampah', 'penjualan_sampahs.jenis_sampah_id', '=', 'jenis_sampah.id');

        // QUERY 4: Restok Barang
        $q4 = DB::table('restok_barangs')
            ->select('restok_barangs.created_at', DB::raw("'Admin Sekolah' as pelaku"), DB::raw("CONCAT('Restok: ', produks.nama_produk) as keterangan"), DB::raw("'keluar_kas' as arus"), 'restok_barangs.total_pengeluaran as nominal')
            ->join('produks', 'restok_barangs.produk_id', '=', 'produks.id');

        // FILTER
        if ($startDate && $endDate) {
            $range = [$startDate . ' 00:00:00', $endDate . ' 23:59:59'];
            $q1->whereBetween('transaksi.created_at', $range);
            $q2->whereBetween('pembelians.created_at', $range);
            $q3->whereBetween('penjualan_sampahs.created_at', $range);
            $q4->whereBetween('restok_barangs.created_at', $range);
        }

        if ($search) {
            $q1->where('siswa.nama_siswa', 'like', '%' . $search . '%');
            $q2->where('siswa.nama_siswa', 'like', '%' . $search . '%');
            $q3->where('nama_pengepul', 'like', '%' . $search . '%');
        }

        return $q1->unionAll($q2)->unionAll($q3)->unionAll($q4)->orderBy('created_at', 'desc');
    }

    public function index(Request $request): View
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        // KPI Calculations (Biarkan sama seperti kode asli Anda)
        $kasMasuk = DB::table('penjualan_sampahs')->sum('total_pendapatan');
        $kasKeluar = DB::table('restok_barangs')->sum('total_pengeluaran');
        $sisaKas = $kasMasuk - $kasKeluar;

        $asetSampah = 0;
        foreach(DB::table('jenis_sampah')->get() as $sampah) {
            $asetSampah += $sampah->total_berat * $sampah->harga_per_kg;
        }

        $totalSaldoSiswa = DB::table('siswa')->sum('saldo');
        $totalSetoranSiswa = DB::table('transaksi')->sum('total_harga');
        $omset = $totalSetoranSiswa + $kasMasuk;

        // Panggil Query Utama (Pakai Pagination)
        $riwayatGabungan = $this->getQueryRiwayat($startDate, $endDate, $search)
                                ->paginate(10)
                                ->withQueryString();

        // Chart Data (Biarkan sama seperti kode asli Anda)
        $pemasukan30Hari = DB::table('penjualan_sampahs')
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(total_pendapatan) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(29))
            ->groupBy('tanggal')->pluck('total', 'tanggal');

        $pengeluaran30Hari = DB::table('restok_barangs')
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(total_pengeluaran) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(29))
            ->groupBy('tanggal')->pluck('total', 'tanggal');

        $chartLabels = []; $incomeData = []; $expenseData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = Carbon::now()->subDays($i)->format('d M');
            $incomeData[] = $pemasukan30Hari->get($date, 0);
            $expenseData[] = $pengeluaran30Hari->get($date, 0);
        }

        return view('laporan-keuangan.index', [
            'sisaKas' => $sisaKas,
            'totalSaldoSiswa' => $totalSaldoSiswa,
            'asetSampah' => $asetSampah,
            'omset' => $omset,
            'riwayatGabungan' => $riwayatGabungan,
            'chartLabels' => json_encode($chartLabels),
            'incomeData' => json_encode($incomeData),
            'expenseData' => json_encode($expenseData),
        ]);
    }

    // FUNCTION BARU: CETAK LAPORAN
    public function cetak(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        // Ambil SEMUA data (tanpa paginate) untuk dicetak
        $dataLaporan = $this->getQueryRiwayat($startDate, $endDate, $search)->get();

        // Total Nominal (Untuk footer tabel)
        $totalNominal = 0;
        foreach($dataLaporan as $d) {
            $totalNominal += $d->nominal;
        }

        return view('laporan-keuangan.cetak', [
            'laporan' => $dataLaporan,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalNominal' => $totalNominal
        ]);
    }
}