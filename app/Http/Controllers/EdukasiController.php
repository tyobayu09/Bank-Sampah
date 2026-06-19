<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    private $materiList = [
        [
            'slug' => 'sampah-organik',
            'title' => 'Sampah Organik',
            'summary' => 'Pelajari tentang sampah yang berasal dari alam dan mudah terurai.',
            'image' => 'https://images.unsplash.com/photo-1595278069441-2cf29f8005a4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#68C5DB]',
            'icon_bg' => 'bg-green-500',
            'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5zm0 9l2.5-1.25L12 8.5l-2.5 1.25L12 11zm0 2.5l-5-2.5-5 2.5L12 22l10-8.5-5-2.5-5 2.5z"/>',
            'content' => '
                <h3>Apa itu Sampah Organik?</h3>
                <p>Sampah organik adalah jenis sampah yang berasal dari sisa-sisa makhluk hidup, baik hewan, tumbuhan, maupun manusia. Sampah ini memiliki sifat <strong>mudah terurai (biodegradable)</strong> secara alami oleh mikroorganisme.</p>
                
                <h4>Contoh Sampah Organik:</h4>
                <ul>
                    <li>Sisa makanan (nasi, lauk pauk, kulit buah).</li>
                    <li>Dedaunan kering dan ranting pohon.</li>
                    <li>Kotoran hewan ternak.</li>
                    <li>Sisa sayuran dari dapur.</li>
                </ul>

                <div class="bg-green-100 p-4 rounded-lg border-l-4 border-green-500 my-4">
                    <strong>💡 Fakta Menarik:</strong> Sampah organik dapat diolah menjadi pupuk kompos yang sangat menyuburkan tanah!
                </div>

                <h4>Cara Mengelola:</h4>
                <p>Jangan membungkus sampah organik dengan plastik. Sebaiknya buang langsung ke lubang biopori atau wadah komposter agar bisa berubah menjadi pupuk.</p>
            '
        ],
        [
            'slug' => 'sampah-anorganik',
            'title' => 'Sampah Anorganik',
            'summary' => 'Sampah yang sulit terurai dan butuh penanganan khusus.',
            'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#2A4B7C]',
            'icon_bg' => 'bg-blue-600',
            'icon' => '<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/>',
            'content' => '
                <h3>Mengenal Sampah Anorganik</h3>
                <p>Sampah anorganik adalah sampah yang dihasilkan dari bahan-bahan non-hayati, baik berupa produk sintetik maupun hasil proses teknologi pengolahan bahan tambang. Sampah ini <strong>sangat sulit terurai</strong> secara alami.</p>
                
                <h4>Contoh Sampah Anorganik:</h4>
                <ul>
                    <li>Botol plastik bekas minuman.</li>
                    <li>Kantong plastik (kresek).</li>
                    <li>Kaleng minuman dan makanan.</li>
                    <li>Kaca, keramik, dan besi.</li>
                </ul>

                <img src="https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=600&q=80" class="rounded-lg shadow-md my-4 w-full h-64 object-cover" alt="Botol Plastik">

                <h4>Bahaya Jika Dibuang Sembarangan:</h4>
                <p>Plastik butuh waktu ratusan tahun untuk hancur. Jika dibuang ke laut, hewan laut bisa memakannya dan mati. Jika dibakar, asapnya bisa menyebabkan penyakit pernapasan.</p>
            '
        ],
        [
            'slug' => 'sampah-b3',
            'title' => 'Limbah B3',
            'summary' => 'Bahan Berbahaya dan Beracun yang tidak boleh dibuang sembarangan.',
            'image' => 'https://images.unsplash.com/photo-1622115366437-67ae4d0c3ca2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#D4A346]',
            'icon_bg' => 'bg-red-500',
            'icon' => '<path d="M12 2L1 21h22L12 2zm1 16h-2v-2h2v2zm0-4h-2v-4h2v4z"/>',
            'content' => '
                <h3>Apa itu Limbah B3?</h3>
                <p>B3 singkatan dari <strong>Bahan Berbahaya dan Beracun</strong>. Ini adalah sampah yang mengandung zat zat yang dapat membahayakan kesehatan manusia, makhluk hidup lain, dan lingkungan hidup.</p>
                
                <h4>Contoh Limbah B3 di Rumah:</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Baterai bekas (mengandung merkuri/timbal).</li>
                    <li>Lampu neon/bohlam pecah.</li>
                    <li>Kaleng semprotan nyamuk (aerosol).</li>
                    <li>Sisa obat-obatan kadaluarsa.</li>
                    <li>Aki kendaraan.</li>
                </ul>

                <div class="bg-red-100 p-4 rounded-lg border-l-4 border-red-500 my-4 text-red-700">
                    <strong>⚠️ PERINGATAN:</strong> Jangan pernah membuang sampah B3 dicampur dengan sampah biasa atau dibakar!
                </div>
            '
        ],
        [
            'slug' => 'konsep-3r',
            'title' => 'Konsep 3R',
            'summary' => 'Reduce, Reuse, Recycle. Cara jitu menyelamatkan bumi.',
            'image' => 'https://images.unsplash.com/photo-1536630596251-c037b38d617f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#4EA699]',
            'icon_bg' => 'bg-green-600',
            'icon' => '<path d="M21 12l-4-4v3H8.3c-1.7 0-3.3 1.3-3.3 3s1.6 3 3.3 3H19v2H8.3C4.9 19 2 16.3 2 13s2.9-6 6.3-6H17V4l4 4l-4 4z"/>',
            'content' => '
                <h3>Mengenal Prinsip 3R</h3>
                <p>3R adalah langkah utama dalam pengelolaan sampah yang bijak. Langkah ini terdiri dari:</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
                    <div class="bg-green-50 p-4 rounded text-center">
                        <h4 class="text-green-700 font-bold">1. Reduce (Kurangi)</h4>
                        <p class="text-sm">Mengurangi timbulan sampah. Contoh: Membawa botol minum sendiri, menolak kantong plastik.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded text-center">
                        <h4 class="text-blue-700 font-bold">2. Reuse (Guna Ulang)</h4>
                        <p class="text-sm">Menggunakan kembali barang. Contoh: Menggunakan kaleng bekas untuk pot bunga.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded text-center">
                        <h4 class="text-yellow-700 font-bold">3. Recycle (Daur Ulang)</h4>
                        <p class="text-sm">Mengolah sampah menjadi barang baru. Contoh: Mengolah botol plastik menjadi kerajinan.</p>
                    </div>
                </div>
            '
        ],
        [
            'slug' => 'sampah-jadi-uang',
            'title' => 'Sampah Jadi Uang',
            'summary' => 'Bagaimana mengubah sampah menjadi nilai ekonomis.',
            'image' => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#E08E79]',
            'icon_bg' => 'bg-yellow-500',
            'icon' => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.15-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.47.33 2.62 1.25 2.75 3.01h-2.07c-.11-.84-.71-1.39-2.05-1.39-1.25 0-2.01.62-2.01 1.49 0 .8.55 1.3 2.5 1.81 2.48.61 4.35 1.66 4.35 3.74 0 1.8-1.35 2.94-3.15 3.24z"/>',
            'content' => '
                <h3>Bank Sampah</h3>
                <p>Tahukah kamu? Sampah yang sudah dipilah bisa dijual ke Bank Sampah. Di sana, sampahmu akan ditimbang dan dihargai dengan uang tabungan.</p>
                <p>Jenis sampah yang laku dijual:</p>
                <ul>
                    <li>Kardus dan kertas bekas.</li>
                    <li>Botol plastik bersih.</li>
                    <li>Logam (besi, aluminium).</li>
                    <li>Jelantah (minyak goreng bekas).</li>
                </ul>
            '
        ],
        [
            'slug' => 'cara-memilah',
            'title' => 'Cara Memilah',
            'summary' => 'Panduan praktis memisahkan sampah di rumah.',
            'image' => 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'bar_color' => 'bg-[#8E44AD]',
            'icon_bg' => 'bg-purple-600',
            'icon' => '<path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/>',
            'content' => '
                <h3>Langkah Memilah Sampah</h3>
                <p>Memilah sampah harus dimulai dari diri sendiri di rumah. Berikut caranya:</p>
                <ol>
                    <li>Sediakan minimal 2 tempat sampah berbeda warna (Hijau untuk Organik, Kuning/Biru untuk Anorganik).</li>
                    <li>Bersihkan sampah anorganik (seperti botol susu/cup minuman) dari sisa makanan sebelum dibuang.</li>
                    <li>Lipat kemasan karton/kardus agar hemat tempat.</li>
                    <li>Pisahkan sampah berbahaya (Baterai) di wadah terpisah yang aman.</li>
                </ol>
            '
        ],
    ];

    public function index()
    {
        return view('siswa.edukasi.index', [
            'materi' => $this->materiList
        ]);
    }

    public function show($slug)
    {
        // Cari data berdasarkan slug
        $data = collect($this->materiList)->firstWhere('slug', $slug);

        if (!$data) {
            abort(404);
        }

        return view('siswa.edukasi.detail', compact('data'));
    }
}