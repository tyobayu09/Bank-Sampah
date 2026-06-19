<x-siswa-layout>
    {{-- 
    WRAPPER HALAMAN UTAMA 
    Memberikan latar belakang yang lembut agar konten utama menonjol
    --}}
    <div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
        
        {{-- KONTAINER UTAMA --}}
        <div class="max-w-4xl mx-auto">
            
            {{-- TOMBOL KEMBALI (Di luar kartu) --}}
            <div class="mb-6">
                <a href="{{ route('siswa.edukasi') }}" class="inline-flex items-center text-slate-500 hover:text-[#00A3E0] transition-colors font-semibold group">
                    <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center mr-2 group-hover:bg-[#00A3E0] group-hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                    Kembali ke Materi
                </a>
            </div>

            {{-- KARTU KONTEN --}}
            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border-4 border-white ring-1 ring-slate-200/50">
                
                {{-- 1. HEADER HALAMAN (Banner Berwarna) --}}
                {{-- Mengambil warna gradien dari controller: $data['color'] --}}
                <div class="bg-gradient-to-r {{ $data['color'] }} px-6 py-10 sm:px-12 relative overflow-hidden text-center sm:text-left">
                    
                    <div class="absolute top-0 right-0 opacity-10 transform translate-x-10 -translate-y-10">
                        <svg width="300" height="300" viewBox="0 0 200 200">
                            <path fill="#FFFFFF" d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,81.6,-46.6C91.4,-34.1,98.1,-19.2,95.8,-5.3C93.5,8.6,82.2,21.5,70.6,32.3C59,43.1,47.1,51.8,35.2,59.3C23.3,66.8,11.4,73.1,-1.2,75.2C-13.8,77.3,-29.9,75.2,-43.3,68.3C-56.7,61.4,-67.4,49.7,-74.8,36.7C-82.2,23.7,-86.3,9.4,-84.3,-4.2C-82.3,-17.8,-74.2,-30.7,-64.1,-41.5C-54,-52.3,-41.9,-61,-29.2,-69C-16.5,-77,-3.2,-84.3,5.6,-85.2C14.4,-86.1,28.8,-80.6,30.5,-76.4Z" transform="translate(100 100)" />
                        </svg>
                    </div>

                    <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                        {{-- Ikon Judul (Opsional, jika ada) --}}
                        <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-inner border border-white/30 shrink-0">
                             {{-- Menggunakan switch icon sederhana berdasarkan judul --}}
                             @switch($data['title'])
                                @case('Sampah Organik') <span class="text-4xl">🍃</span> @break
                                @case('Sampah Anorganik') <span class="text-4xl">🥤</span> @break
                                @case('Sampah B3 Berbahaya') <span class="text-4xl">⚠️</span> @break
                                @case('Konsep 3R') <span class="text-4xl">♻️</span> @break
                                @case('Sampah Jadi Uang') <span class="text-4xl">💰</span> @break
                                @default <span class="text-4xl">📚</span>
                            @endswitch
                        </div>

                        <div>
                            <h1 class="text-3xl md:text-5xl font-black text-white drop-shadow-md tracking-tight mb-2">
                                {{ $data['title'] }}
                            </h1>
                            <p class="text-white/90 text-lg font-medium">
                                Yuk, pelajari materi ini agar kamu makin paham!
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2. BODY KONTEN --}}
                <div class="p-6 sm:p-12 bg-[#FDFDFD]">
                    
                    {{-- ILUSTRASI GAMBAR (Kartun) --}}
                    {{-- Menampilkan gambar yang relevan di tengah atas --}}
                    <div class="flex justify-center mb-10 -mt-20">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-black/10 rounded-3xl transform translate-y-4 blur-md transition-all group-hover:translate-y-6 group-hover:blur-lg"></div>
                            @switch($data['title'])
                                @case('Sampah Organik')
                                    <img src="{{ asset('storage/edukasi/organik.png') }}""
                                        class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi Organik">
                                    @break
                                @case('Sampah Anorganik')
                                    <img src="{{ asset('storage/edukasi/anorganik.png') }}"
                                        class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi Anorganik">
                                    @break
                                @case('Sampah B3 Berbahaya')
                                    <img src="{{ asset('storage/edukasi/b3.png') }}"
                                         class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi b3">
                                    @break
                                @case('Konsep 3R')
                                   <img src="{{ asset('storage/edukasi/3r.png') }}"
                                         class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi 3R">
                                    @break
                                @case('Sampah Jadi Uang')
                                    <img src="{{ asset('storage/edukasi/sampahjadiuang.png') }}"
                                         class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi Uang dari Sampah">
                                    @break
                                @default
                                    <img src="{{ asset('storage/edukasi/milahsampah.png') }}"
                                         class="relative rounded-3xl border-[10px] border-white shadow-lg w-full max-w-md h-auto object-cover transform transition group-hover:-translate-y-2" alt="Ilustrasi Memilah sampah">
                            @endswitch
                        </div>
                    </div>

                    {{-- ISI TEKS --}}
                    {{-- Class khusus 'student-content' untuk styling CSS ajaib --}}
                    <div class="student-content text-slate-700 text-lg leading-relaxed max-w-3xl mx-auto">
                        {!! $data['content'] !!}
                    </div>

                </div>

                {{-- 3. FOOTER KARTU --}}
                <div class="bg-slate-50 px-6 py-8 sm:px-12 text-center border-t border-slate-100">
                    <p class="text-slate-400 text-sm mb-4">Sudah selesai membaca? Jangan lupa praktikkan ya!</p>
                    <a href="{{ route('siswa.edukasi') }}" class="inline-block px-10 py-3 bg-[#00A3E0] text-white font-bold rounded-full shadow-lg hover:bg-[#008CC1] hover:shadow-xl hover:-translate-y-1 transition-all transform active:scale-95">
                        Oke, Saya Paham! 👍
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- 
    CSS KHUSUS (Custom Styling)
    Mengubah tag HTML standar menjadi elemen visual menarik tanpa ubah Controller
    --}}
    <style>
        /* Menggunakan font sistem yang bersih */
        .student-content {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        /* Jarak antar paragraf */
        .student-content p {
            margin-bottom: 1.75rem;
            font-size: 1.15rem;
            color: #475569;
        }

        /* STYLING JUDUL (H3) -> Menjadi "Pita/Banner"
        */
        .student-content h3 {
            display: inline-block;
            background: #e0f2fe; /* sky-100 */
            color: #0284c7; /* sky-600 */
            font-size: 1.4rem;
            font-weight: 800;
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            margin-top: 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 4px 0 #bae6fd; /* Efek 3D */
            border: 2px solid #bae6fd;
        }

        /* STYLING LIST (UL) -> Grid Kartu
        */
        .student-content ul {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Responsif */
            gap: 1rem;
        }

        /* Item List (LI) -> Menjadi Kotak Kartu */
        .student-content ul li {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 1.25rem 1.25rem 1.25rem 3.5rem; /* Padding kiri besar untuk ikon */
            border-radius: 1rem;
            position: relative;
            font-weight: 600;
            color: #334155;
            transition: all 0.3s ease;
        }

        .student-content ul li:hover {
            border-color: #38bdf8;
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }

        /* Ikon Centang Hijau Kustom */
        .student-content ul li::before {
            content: '✓';
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 2rem;
            height: 2rem;
            background: #22c55e;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 2px 4px rgb(34 197 94 / 0.3);
        }

        /* STYLING LIST ANGKA (OL) -> Langkah-langkah
        */
        .student-content ol {
            counter-reset: steps;
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }

        .student-content ol li {
            position: relative;
            counter-increment: steps;
            background: #fffbeb; /* amber-50 */
            margin-bottom: 0.75rem;
            padding: 1rem 1rem 1rem 3.5rem;
            border-radius: 0.75rem;
            border-left: 4px solid #f59e0b; /* amber-500 */
            color: #78350f;
        }

        .student-content ol li::before {
            content: counter(steps);
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.75rem;
            height: 1.75rem;
            background: #f59e0b;
            color: white;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* STYLING TEKS PENTING (Strong) -> Stabilo
        */
        .student-content strong {
            background: linear-gradient(120deg, #fef08a 0%, #fef08a 100%);
            background-repeat: no-repeat;
            background-size: 100% 40%;
            background-position: 0 88%;
            color: #854d0e;
            padding: 0 2px;
        }

        /* Styling Khusus Peringatan Merah (B3) */
        .student-content .text-red-600 {
            display: block;
            background: #fee2e2;
            color: #ef4444;
            padding: 1rem;
            border-radius: 0.75rem;
            border: 2px dashed #f87171;
            text-align: center;
            margin-top: 1rem;
            animation: pulse 2s infinite;
        }

        /* Reset style bawaan controller yang tidak pas */
        .student-content .bg-purple-50 {
            background: none !important;
            padding: 0 !important;
        }
        
        .student-content .space-y-4 > div {
             background: white;
             border: 2px solid #e9d5ff; /* purple-200 */
             padding: 1.5rem;
             border-radius: 1rem;
             margin-bottom: 1rem;
             box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }
        .student-content .space-y-4 > div strong {
             background: none;
             color: #9333ea;
             font-size: 1.2rem;
             display: block;
             margin-bottom: 0.5rem;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
    </style>
</x-siswa-layout>