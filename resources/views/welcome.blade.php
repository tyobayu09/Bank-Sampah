<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bank Sampah - SDN 1 Candisari</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="antialiased bg-white text-gray-800 overflow-x-hidden flex flex-col min-h-screen">

    <header class="w-full bg-white/90 backdrop-blur-md fixed top-0 left-0 z-50 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/logo/logo-sekolah.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                <div>
                    <span class="block text-lg font-bold text-emerald-600 tracking-tight leading-none">BANK
                        SAMPAH</span>
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">SDN 1 Candisari</span>
                </div>
            </div>
        </div>
    </header>

    <section
        class="w-full max-w-7xl mx-auto px-6 flex flex-col lg:flex-row items-center justify-center min-h-screen pt-20 border-b border-gray-100">

        <div class="w-full lg:w-1/2 flex flex-col space-y-6 select-none pl-4 lg:pl-0 mt-10 lg:mt-0">
            <div class="relative group">
                <h1
                    class="text-[70px] sm:text-[90px] md:text-[110px] leading-none font-light text-emerald-600 transition-all duration-300">
                    reuse
                </h1>
                <p
                    class="text-sm md:text-base text-gray-400 font-light tracking-widest absolute -bottom-2 left-[180px] sm:left-[240px] md:left-[290px] bg-white px-2">
                    reuse recoverable trash
                </p>
            </div>
            <div class="relative group pl-8 sm:pl-16">
                <h1
                    class="text-[70px] sm:text-[90px] md:text-[110px] leading-none font-light text-emerald-600 transition-all duration-300">
                    reduce
                </h1>
                <p
                    class="text-sm md:text-base text-gray-400 font-light tracking-widest absolute -bottom-2 left-[180px] sm:left-[240px] md:left-[290px] bg-white px-2">
                    reduce useless trash
                </p>
            </div>
            <div class="relative group">
                <h1
                    class="text-[70px] sm:text-[90px] md:text-[110px] leading-none font-light text-emerald-600 transition-all duration-300">
                    recycle
                </h1>
                <p
                    class="text-sm md:text-base text-gray-400 font-light tracking-widest absolute -bottom-2 left-[200px] sm:left-[270px] md:left-[320px] bg-white px-2">
                    recycle anorganic trash
                </p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 mt-20 lg:mt-0 text-center lg:text-left relative z-10 pb-20 lg:pb-0">
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-600 uppercase leading-tight mb-6">
                Welcome to <br>
                <span class="text-emerald-600">SIMBAH</span>
            </h2>

            <p class="text-lg text-gray-400 font-light max-w-lg mx-auto lg:mx-0 mb-10 leading-relaxed">
                Sistem Informasi Bank Sampah Platform digital edukasi ekonomi sirkular SDN 1 Candisari. Mengubah sampah
                menjadi
                tabungan
                masa
                depan
                siswa.
            </p>

            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="inline-block px-10 py-3 border-2 border-emerald-600 bg-emerald-600 text-white font-bold rounded-full hover:bg-emerald-700 hover:border-emerald-700 transition-all duration-300 uppercase tracking-widest text-sm shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Login
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-12 py-3 border-2 border-emerald-600 text-emerald-600 font-bold rounded-full hover:bg-emerald-600 hover:text-white transition-all duration-300 uppercase tracking-widest text-sm shadow-md hover:shadow-lg">
                            LOGIN
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </section>

    <section class="w-full bg-gray-50/50 py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Edukasi Sejak Dini</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Membangun karakter siswa SDN 1 Candisari untuk peduli lingkungan dan memahami konsep ekonomi
                            sirkular sejak usia sekolah dasar.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Transparan & Aman</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Setiap gram sampah yang disetor tercatat secara digital. Siswa dapat melihat saldo tabungan
                            mereka kapan saja secara transparan.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Belanja Koperasi</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Saldo sampah tidak hanya angka, tapi bisa langsung digunakan untuk membeli alat tulis dan
                            kebutuhan di koperasi sekolah.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Ekonomi Sirkular</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Mengubah paradigma "Buang Sampah" menjadi "Tabung Sampah". Mengolah limbah menjadi sumber
                            daya bernilai ekonomi.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Lingkungan Asri</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Mewujudkan lingkungan SDN 1 Candisari yang lebih bersih, sehat, dan nyaman untuk kegiatan
                            belajar mengajar.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 group">
                    <div class="shrink-0">
                        <div
                            class="w-12 h-12 border border-gray-200 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:border-emerald-500 transition-colors">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wide mb-2 text-sm">Sistem Digital</h3>
                        <p class="text-sm text-gray-500 font-light leading-relaxed">
                            Tidak ada lagi catatan kertas yang hilang. Semua riwayat setoran dan penarikan tercatat rapi
                            dalam sistem aplikasi.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer
        class="w-full text-center py-8 text-xs text-gray-400 uppercase tracking-widest bg-white border-t border-gray-100 mt-auto">
        &copy; {{ date('Y') }} SDN 1 Candisari.
    </footer>

</body>

</html>