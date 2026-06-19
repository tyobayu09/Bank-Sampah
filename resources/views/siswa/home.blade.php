<x-siswa-layout>
    <div class="w-full min-h-screen bg-slate-50 text-slate-800 font-sans pb-24">

        {{-- HERO SECTION --}}
        <section class="relative pt-12 pb-24 overflow-hidden">
            <div
                class="absolute top-0 right-0 -mr-20 -mt-20 w-[30rem] h-[30rem] bg-emerald-100 rounded-full blur-3xl opacity-60">
            </div>
            <div class="absolute bottom-0 left-0 -ml-20 w-80 h-80 bg-lime-100 rounded-full blur-3xl opacity-60"></div>

            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>

            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative z-10">

                {{-- Left Side: Typography --}}
                <div class="space-y-6 order-2 lg:order-1">
                    <div
                        class="inline-flex items-center space-x-2 bg-white border border-slate-200 rounded-full px-4 py-1.5 shadow-sm">
                        <span class="w-2.5 h-2.5 rounded-full bg-lime-500 animate-pulse"></span>
                        <span class="text-sm font-bold text-slate-600 tracking-wide uppercase">Bank Sampah Siswa</span>
                    </div>

                    <h1 class="text-5xl lg:text-7xl font-black tracking-tight leading-[1.1] text-slate-900">
                        Hai, <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-lime-600">
                            {{ explode(' ', $siswa->nama_siswa)[0] }}
                        </span> 👋
                    </h1>

                    <p class="text-lg text-slate-600 max-w-lg leading-relaxed font-medium">
                        Halo <span class="text-emerald-700 font-bold">{{ $siswa->nama_siswa }}</span>! <br>
                        Ubah sampahmu jadi cuan. Yuk cek tabunganmu hari ini dan lihat seberapa besar dampakmu bagi
                        bumi!
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-4">
                        <a href="#riwayat"
                            class="px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-200 hover:shadow-emerald-300 transform hover:-translate-y-1 flex items-center gap-2">
                            Lihat Transaksi<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Right Side: Image & Saldo Card --}}
                <div class="relative flex justify-center lg:justify-end order-1 lg:order-2 mt-8 lg:mt-0">

                    <div
                        class="absolute inset-0 bg-gradient-to-b from-white to-slate-100 rounded-t-[12rem] w-full max-w-[24rem] mx-auto lg:mr-0 transform translate-y-8 -z-10 border border-slate-100 shadow-[0_0_40px_rgba(0,0,0,0.05)]">
                    </div>

                    <div class="absolute top-4 right-8 text-yellow-400 text-5xl animate-bounce-slow">✱</div>
                    <div class="absolute bottom-24 -left-4 text-emerald-400 text-3xl">✦</div>

                    <div class="relative w-[22rem] h-[28rem]">
                        @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                            <img src="{{ asset('storage/' . $siswa->foto) }}"
                                class="w-full h-full object-cover rounded-t-[12rem] rounded-b-3xl shadow-2xl transition duration-500 ease-in-out border-[6px] border-white"
                                alt="Foto Profil">
                        @else
                            <div
                                class="w-full h-full bg-slate-200 rounded-t-[12rem] rounded-b-3xl flex items-center justify-center border-[6px] border-white shadow-xl">
                                <span class="text-8xl font-black text-slate-400 select-none">
                                    {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                                </span>
                            </div>
                        @endif

                        <div
                            class="absolute bottom-6 -left-10 bg-white p-6 rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] max-w-[220px] z-20 border border-slate-100 transform hover:scale-105 transition duration-300">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="bg-lime-100 p-2.5 rounded-xl text-lime-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total
                                    Saldo</span>
                            </div>
                            <p class="text-3xl font-black text-slate-800">
                                Rp {{ number_format($siswa->saldo, 0, ',', '.') }}
                            </p>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span
                                    class="text-xs text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-md">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- RIWAYAT TRANSAKSI SECTION (Clean Card Style) --}}
        <section id="riwayat" class="max-w-7xl mx-auto px-6 mt-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Table Column --}}
                <div class="lg:col-span-2">
                    <div class="flex justify-between items-end mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">Riwayat <span
                                    class="text-emerald-600">Terbaru</span></h2>
                            <p class="text-slate-500 text-sm mt-1">Cek aktifitas penyetoran sampahmu.</p>
                        </div>
                        <a href="{{ route('siswa.transaksi') }}"
                            class="text-sm font-bold text-emerald-600 hover:text-emerald-800 flex items-center gap-1 transition">
                            Lihat Semua <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div
                        class="bg-white rounded-3xl p-1 shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                        <div class="overflow-x-auto rounded-2xl">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                            Tanggal</th>
                                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                            Keterangan</th>
                                        <th
                                            class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">
                                            Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse ($riwayat as $transaksi)
                                        <tr class="group hover:bg-slate-50 transition duration-150">
                                            <td class="py-4 px-6 text-sm text-slate-500 whitespace-nowrap font-medium">
                                                {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}
                                                <span
                                                    class="text-xs text-slate-400 ml-1 block">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('H:i') }}
                                                    WIB</span>
                                            </td>
                                            <td
                                                class="py-4 px-6 text-sm text-slate-700 font-semibold group-hover:text-emerald-700 transition">
                                                {{ $transaksi->keterangan }}
                                            </td>
                                            <td class="py-4 px-6 text-sm font-bold text-right">
                                                @if ($transaksi->jumlah > 0)
                                                    <div
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        + Rp {{ number_format($transaksi->jumlah) }}
                                                    </div>
                                                @else
                                                    <div
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        - Rp {{ number_format(abs($transaksi->jumlah)) }}
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-12">
                                                <div class="flex flex-col items-center justify-center text-slate-400">
                                                    <svg class="w-12 h-12 mb-3 text-slate-300" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                        </path>
                                                    </svg>
                                                    <p>Belum ada riwayat transaksi.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Quote Column --}}
                <div class="lg:col-span-1 mt-10 lg:mt-0">
                    <div
                        class="h-full bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl p-8 flex flex-col justify-center relative overflow-hidden shadow-2xl shadow-emerald-200">
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-yellow-400/20 rounded-full blur-2xl"></div>

                        <div class="relative z-10 text-center">
                            <span class="text-6xl text-emerald-300 opacity-40 font-serif leading-none">“</span>
                            <p class="text-xl md:text-2xl font-bold leading-relaxed text-white mb-6 -mt-4">
                                Menabung sampah berarti menabung masa depan.
                            </p>
                            <div
                                class="inline-block px-4 py-1 rounded-full bg-white/20 backdrop-blur-sm border border-white/10">
                                <p class="text-xs font-bold tracking-widest uppercase text-white">Bank Sampah Kita</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- INFOGRAPHIC SECTION (BARU DITAMBAHKAN) --}}
        <section class="max-w-7xl mx-auto px-6 mt-12">
            <div class="flex flex-col lg:flex-row justify-between items-end mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Panduan <span class="text-emerald-600">Pilah
                            Sampah</span></h2>
                    <p class="text-slate-500 text-sm mt-1">Kenali jenis sampahmu agar bumi tetap lestari.</p>
                </div>
            </div>

            <div
                class="bg-white rounded-3xl p-4 shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex justify-center">
                {{-- Pastikan file gambar Anda di rename menjadi 'pilah-sampah.jpg' dan ditaruh di folder public/img
                --}}
                {{-- Jika Anda menaruhnya di folder 'public', path-nya adalah asset('pilah-sampah.jpg') --}}
                <img src="{{ asset('storage/edukasi/pilah-sampah.jpg') }}" alt="Infografis Pilah Sampah"
                    class="w-full max-w-4xl h-auto rounded-2xl object-cover hover:scale-[1.01] transition duration-500">
            </div>
        </section>

    </div>
</x-siswa-layout>