<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\Pembelian; // <-- GANTI DARI Penarikan

class SiswaDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk siswa yang login.
     * (METHOD INI PENTING UNTUK HALAMAN /home)
     */
    public function index(): View
    {
        // 1. Ambil data siswa yang sedang login
        $siswa = Auth::guard('siswa')->user();
        $siswaId = $siswa->id;

        // 2. Ambil data Setoran (dari tabel Transaksi)
        $setoran = Transaksi::select(
                'transaksi.created_at as tanggal', 
                DB::raw("CONCAT('Setoran - ', jenis_sampah.nama_jenis) as keterangan"), 
                'transaksi.total_harga as jumlah'
            )
            ->join('jenis_sampah', 'transaksi.jenis_sampah_id', '=', 'jenis_sampah.id')
            ->where('transaksi.siswa_id', $siswaId);

        // --- INI PERBAIKANNYA ---
        // 3. Ambil data Pembelian Koperasi (bukan penarikan)
        $pembelian = Pembelian::select(
                'pembelians.created_at as tanggal',
                DB::raw("CONCAT('Beli - ', produks.nama_produk) as keterangan"),
                DB::raw("-pembelians.total_harga as jumlah") // Buat jumlah jadi negatif
            )
            ->join('produks', 'pembelians.produk_id', '=', 'produks.id')
            ->where('pembelians.siswa_id', $siswaId);
        // --- AKHIR PERBAIKAN ---

        // 4. Gabungkan keduanya, urutkan, dan ambil 5 terakhir
        $riwayat = $setoran->union($pembelian) // <-- Ganti $penarikan
                          ->orderBy('tanggal', 'desc')
                          ->take(5) // Ambil 5 riwayat terakhir
                          ->get();
        
        // 5. Kirim data ke view
        return view('siswa.home', [
            'siswa' => $siswa,
            'riwayat' => $riwayat
        ]);
    }

    /**
     * Menampilkan SEMUA riwayat transaksi siswa.
     * (METHOD INI UNTUK HALAMAN /transaksi)
     */
    public function showTransaksi(): View
    {
        // 1. Ambil data siswa yang sedang login
        $siswaId = Auth::guard('siswa')->id();

        // 2. Ambil data Setoran
        $setoran = Transaksi::select(
                'transaksi.created_at as tanggal',
                DB::raw("CONCAT('Setoran - ', jenis_sampah.nama_jenis) as keterangan"),
                'transaksi.total_harga as jumlah'
            )
            ->join('jenis_sampah', 'transaksi.jenis_sampah_id', '=', 'jenis_sampah.id')
            ->where('transaksi.siswa_id', $siswaId);

        // --- INI PERBAIKANNYA ---
        // 3. Ambil data Pembelian Koperasi
        $pembelian = Pembelian::select(
                'pembelians.created_at as tanggal',
                DB::raw("CONCAT('Beli - ', produks.nama_produk) as keterangan"),
                DB::raw("-pembelians.total_harga as jumlah")
            )
            ->join('produks', 'pembelians.produk_id', '=', 'produks.id')
            ->where('pembelians.siswa_id', $siswaId);
        // --- AKHIR PERBAIKAN ---

        // 4. Gabungkan keduanya dan urutkan
        $riwayat = $setoran->union($pembelian) // <-- Ganti $penarikan
                          ->orderBy('tanggal', 'desc')
                          ->get(); // Ambil semua data
        
        // 5. Kirim data ke view
        return view('siswa.transaksi', [
            'riwayat' => $riwayat
        ]);
    }
    /**
     * Menampilkan halaman detail edukasi berdasarkan slug.
     */
    public function showEdukasi($slug): View
    {
        // Database Sederhana (Array) untuk Materi
        $materi = [
            'sampah-organik' => [
                'title' => 'Sampah Organik',
                'color' => 'from-green-500 to-green-400',
                'icon' => 'leaf', // Identitas ikon
                'image' => 'https://images.unsplash.com/photo-1622328307140-96e34510769a?q=80&w=800&auto=format&fit=crop', // Foto Kompos
                'content' => '
                    <p class="mb-4">Sampah organik adalah limbah yang berasal dari sisa-sisa makhluk hidup, baik hewan, tanaman, maupun manusia yang dapat terurai secara alami (biodegradable).</p>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Contoh Sampah Organik:</h3>
                    <ul class="list-disc list-inside mb-4 ml-4 text-gray-700">
                        <li>Sisa makanan (nasi, sayur, lauk pauk)</li>
                        <li>Kulit buah-buahan</li>
                        <li>Daun-daunan kering</li>
                        <li>Ranting pohon</li>
                    </ul>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Manfaat:</h3>
                    <p>Sampah ini sangat berharga! Jika diolah dengan benar, sampah organik bisa menjadi <strong>pupuk kompos</strong> yang menyuburkan tanah, atau bahkan menjadi pakan ternak (maggot).</p>'
            ],
            'sampah-anorganik' => [
                'title' => 'Sampah Anorganik',
                'color' => 'from-blue-500 to-blue-400',
                'icon' => 'bottle',
                'image' => 'https://images.unsplash.com/photo-1591193686104-fddba4d0e4d8?q=80&w=800&auto=format&fit=crop', // Foto Botol
                'content' => '
                    <p class="mb-4">Sampah anorganik adalah sampah yang dihasilkan dari bahan-bahan non-hayati, baik berupa produk sintetik maupun hasil proses teknologi pengolahan bahan tambang.</p>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Apa yang bisa ditabung?</h3>
                    <p class="mb-4">Di Bank Sampah kita, inilah jenis yang paling dicari karena memiliki nilai ekonomis:</p>
                    <ul class="list-disc list-inside mb-4 ml-4 text-gray-700">
                        <li>Botol Plastik (PET)</li>
                        <li>Kertas HVS & Kardus</li>
                        <li>Kaleng Minuman (Logam)</li>
                        <li>Botol Kaca</li>
                    </ul>
                    <p>Jenis sampah ini membutuhkan waktu ratusan tahun untuk terurai. Oleh karena itu, <strong>DAUR ULANG</strong> adalah solusi terbaik.</p>'
            ],
            'sampah-b3' => [
                'title' => 'Sampah B3 Berbahaya',
                'color' => 'from-red-500 to-red-400',
                'icon' => 'warning',
                'image' => 'https://images.unsplash.com/photo-1614756592633-e8c087401691?q=80&w=800&auto=format&fit=crop', // Foto Baterai
                'content' => '
                    <p class="mb-4">B3 singkatan dari <strong>Bahan Berbahaya dan Beracun</strong>. Sampah ini mengandung zat yang bisa merusak lingkungan dan kesehatan manusia jika dibuang sembarangan.</p>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Contoh Sampah B3 di Rumah:</h3>
                    <ul class="list-disc list-inside mb-4 ml-4 text-gray-700">
                        <li>Baterai bekas</li>
                        <li>Lampu neon / bohlam pecah</li>
                        <li>Kemasan obat nyamuk kaleng</li>
                        <li>Botol bekas pembersih lantai</li>
                    </ul>
                    <p class="font-bold text-red-600">PENTING: Jangan campur sampah ini dengan sampah lain! Pisahkan dalam wadah khusus.</p>'
            ],
            'konsep-3r' => [
                'title' => 'Konsep 3R',
                'color' => 'from-purple-500 to-purple-400',
                'icon' => 'recycle',
                'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=800&auto=format&fit=crop', // Foto Recycle
                'content' => '
                    <p class="mb-4">3R adalah prinsip utama dalam pengelolaan sampah yang bijak.</p>
                    <div class="space-y-4">
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <strong class="text-purple-700 text-lg">1. Reduce (Kurangi)</strong>
                            <p>Kurangi timbulan sampah. Contoh: Bawa botol minum sendiri, tolak kantong plastik saat belanja.</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <strong class="text-purple-700 text-lg">2. Reuse (Gunakan Kembali)</strong>
                            <p>Gunakan barang lebih dari sekali. Contoh: Gunakan kaleng bekas untuk tempat pensil, gunakan kertas bekas untuk coretan.</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <strong class="text-purple-700 text-lg">3. Recycle (Daur Ulang)</strong>
                            <p>Mengolah sampah menjadi produk baru. Inilah yang dilakukan Bank Sampah!</p>
                        </div>
                    </div>'
            ],
            'sampah-jadi-uang' => [
                'title' => 'Sampah Jadi Uang',
                'color' => 'from-yellow-500 to-yellow-400',
                'icon' => 'money',
                'image' => 'https://images.unsplash.com/photo-1579621970563-ebec7560eb3e?q=80&w=800&auto=format&fit=crop', // Foto Uang
                'content' => '
                    <p class="mb-4">Tahukah kamu? Sampah yang kamu anggap kotor ternyata memiliki nilai ekonomi.</p>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Cara Kerja Bank Sampah:</h3>
                    <ol class="list-decimal list-inside mb-4 ml-4 text-gray-700 space-y-2">
                        <li>Kumpulkan & Pilah sampah di rumah.</li>
                        <li>Bawa ke sekolah saat jadwal penyetoran.</li>
                        <li>Petugas akan menimbang sampahmu.</li>
                        <li>Berat sampah dikalikan harga pasaran.</li>
                        <li>Uangnya langsung masuk ke <strong>Saldo Tabunganmu!</strong></li>
                    </ol>
                    <p>Saldo ini bisa kamu gunakan untuk membeli keperluan sekolah di Koperasi.</p>'
            ],
            'cara-memilah' => [
                'title' => 'Cara Memilah Sampah',
                'color' => 'from-gray-500 to-gray-400',
                'icon' => 'sort',
                'image' => 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?q=80&w=800&auto=format&fit=crop', // Foto Tong Sampah
                'content' => '
                    <p class="mb-4">Memilah sampah adalah langkah awal yang paling penting.</p>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Tips Memilah yang Benar:</h3>
                    <ul class="list-disc list-inside mb-4 ml-4 text-gray-700 space-y-2">
                        <li><strong>Sediakan 2-3 tempat sampah:</strong> Satu untuk organik, satu untuk anorganik (plastik/kertas).</li>
                        <li><strong>Bersihkan:</strong> Sebelum menyetor botol/gelas plastik, buang dulu isinya dan bilas sedikit agar tidak lengket dan bau.</li>
                        <li><strong>Lipat/Remas:</strong> Remas botol plastik atau lipat kardus agar tidak memakan banyak tempat.</li>
                    </ul>'
            ],
        ];

        // Jika slug tidak ditemukan, tampilkan 404
        if (!array_key_exists($slug, $materi)) {
            abort(404);
        }

        return view('siswa.edukasi-detail', ['data' => $materi[$slug]]);
    }
}