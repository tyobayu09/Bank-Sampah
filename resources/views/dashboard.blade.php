<x-admin-layout>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="flex flex-col md:flex-row justify-between items-center mb-10">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard Ringkasan</h2>
            <p class="text-gray-400 text-sm mt-1">Pantau perkembangan bank sampah secara real-time.</p>
        </div>
        <div class="flex items-center gap-3">
            <span
                class="px-4 py-2 bg-white rounded-full text-xs font-bold text-gray-500 shadow-sm border border-gray-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ now()->format('d F Y') }}
            </span>
        </div>
    </div>

    {{-- 1. STATISTIC CARDS (GLOBAL - Tidak Terpengaruh Filter agar tetap menampilkan total aset) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        {{-- Card 1: Nasabah --}}
        <div
            class="bg-white p-6 rounded-3xl shadow-sm border border-gray-50 hover:shadow-lg transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-24 h-24 bg-rose-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110">
            </div>
            <div
                class="w-12 h-12 rounded-2xl bg-rose-100 flex items-center justify-center text-rose-500 mb-4 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold text-gray-800">{{ $totalSiswa }}</h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mt-1">Total Nasabah</p>
                <div
                    class="mt-4 inline-flex items-center px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold">
                    <span class="mr-1">●</span> Siswa Aktif
                </div>
            </div>
        </div>

        {{-- Card 2: Keuangan --}}
        <div
            class="bg-white p-6 rounded-3xl shadow-sm border border-gray-50 hover:shadow-lg transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-24 h-24 bg-amber-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110">
            </div>
            <div
                class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-500 mb-4 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold text-gray-800">
                    <span class="text-lg text-gray-400 font-medium">Rp</span>
                    {{ number_format($totalUangTunai / 1000, 0, ',', '.') }}<span
                        class="text-lg text-gray-400 font-medium">rb</span>
                </h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mt-1">Kas Tunai</p>
                <div
                    class="mt-4 inline-flex items-center px-2.5 py-1 rounded-lg bg-amber-50 text-amber-600 text-xs font-bold">
                    <span class="mr-1">●</span> Keuangan
                </div>
            </div>
        </div>

        {{-- Card 3: Stok --}}
        <div
            class="bg-white p-6 rounded-3xl shadow-sm border border-gray-50 hover:shadow-lg transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110">
            </div>
            <div
                class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-500 mb-4 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold text-gray-800">
                    {{ number_format($totalBerat, 0, ',', '.') }} <span
                        class="text-lg text-gray-400 font-medium">kg</span>
                </h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mt-1">Stok Gudang</p>
                <div
                    class="mt-4 inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-xs font-bold">
                    <span class="mr-1">●</span> Siap Jual
                </div>
            </div>
        </div>

        {{-- Card 4: Transaksi --}}
        <div
            class="bg-white p-6 rounded-3xl shadow-sm border border-gray-50 hover:shadow-lg transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110">
            </div>
            <div
                class="w-12 h-12 rounded-2xl bg-purple-100 flex items-center justify-center text-purple-500 mb-4 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold text-gray-800">{{ $transaksiHariIni }}</h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mt-1">Transaksi Hari Ini</p>
                <div
                    class="mt-4 inline-flex items-center px-2.5 py-1 rounded-lg bg-purple-50 text-purple-600 text-xs font-bold">
                    <span class="mr-1">●</span> Aktivitas
                </div>
            </div>
        </div>
    </div>

    {{-- 2. FORM FILTER TANGGAL --}}
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end md:items-center">
            
            <div class="w-full md:w-auto">
                <label for="start_date" class="block text-xs font-bold text-gray-500 mb-1 ml-1 uppercase">Mulai Tanggal</label>
                <input type="date" name="start_date" id="start_date" 
                    value="{{ request('start_date') }}"
                    class="w-full md:w-48 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm font-semibold">
            </div>

            <div class="w-full md:w-auto">
                <label for="end_date" class="block text-xs font-bold text-gray-500 mb-1 ml-1 uppercase">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" 
                    value="{{ request('end_date') }}"
                    class="w-full md:w-48 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm font-semibold">
            </div>

            <div class="flex gap-2 w-full md:w-auto mt-2 md:mt-0 md:mb-1 h-10">
                <button type="submit" class="flex-1 md:flex-none px-6 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>
                @if(request('start_date') || request('end_date'))
                    <a href="{{ route('dashboard') }}" class="flex-1 md:flex-none px-4 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl font-bold text-sm transition-colors flex items-center justify-center" title="Reset Filter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- 3. CONTENT (Chart & History) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">

        {{-- CHART --}}
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Statistik Setoran Sampah</h3>
                    <p class="text-sm text-gray-400">
                        @if(request('start_date') && request('end_date'))
                            Periode: {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/y') }}
                        @else
                            Total berat per kategori (Semua Waktu)
                        @endif
                    </p>
                </div>
                <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path>
                    </svg>
                </div>
            </div>
            <div id="topSampahChart" class="w-full"></div>
        </div>

        {{-- RECENT ACTIVITIES --}}
        <div class="lg:col-span-1 bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col h-full">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900">Aktivitas Terbaru</h3>
                <p class="text-sm text-gray-400 font-medium">Transaksi setoran terakhir</p>
            </div>

            <div class="flex-1 overflow-y-auto pr-2 custom-scroll max-h-[400px]">
                @forelse ($recentTransaksi as $transaksi)
                    <div class="flex items-start gap-4 group mb-6 last:mb-0">
                        <div
                            class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center shrink-0 transition-transform group-hover:scale-110">
                            <span class="text-emerald-600 font-bold text-sm tracking-wider">
                                {{ strtoupper(substr($transaksi->siswa->nama_siswa ?? 'NA', 0, 2)) }}
                            </span>
                        </div>

                        <div
                            class="flex-1 min-w-0 pt-0.5 border-b border-gray-50 pb-6 group-last:border-none group-last:pb-0">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="text-sm font-bold text-gray-800 uppercase truncate pr-2">
                                    {{ $transaksi->siswa->nama_siswa ?? 'Siswa' }}
                                </h4>
                                <span class="text-sm font-bold text-emerald-500 whitespace-nowrap">
                                    +Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 leading-snug">
                                Menyetor <span
                                    class="font-bold text-gray-700">{{ $transaksi->jenisSampah->nama_jenis ?? 'Sampah' }}</span>
                                seberat {{ number_format($transaksi->berat, 2) }} kg.
                            </p>

                            <div class="flex items-center gap-1.5 mt-2 text-xs text-gray-400 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $transaksi->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-gray-400 text-sm">Belum ada aktivitas pada periode ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 4. STOK GUDANG GRID --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-6">
            <h3 class="text-lg font-bold text-gray-800">Detail Setoran Masuk</h3>
            @if(request('start_date'))
                 <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-1 rounded-md">Terfilter</span>
            @endif
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($stokGudang as $stok)
                <div
                    class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:border-emerald-200 transition-all group">
                    <div class="flex items-center gap-2 mb-2">
                        <span
                            class="w-2 h-2 rounded-full {{ $stok->total_berat > 50 ? 'bg-emerald-500' : ($stok->total_berat > 10 ? 'bg-amber-400' : 'bg-rose-500') }}"></span>
                        <p class="text-xs font-bold text-gray-400 uppercase truncate" title="{{ $stok->nama_jenis }}">
                            {{ $stok->nama_jenis }}</p>
                    </div>
                    <p class="text-xl font-bold text-gray-800">{{ $stok->total_berat }} <span
                            class="text-xs font-normal text-gray-400">kg</span></p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ApexCharts Script --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const options = {
                series: [{ data: {!! json_encode($chartSeries) !!} }],
                chart: { type: 'bar', height: 320, toolbar: { show: false }, fontFamily: 'Quicksand, sans-serif' },
                plotOptions: {
                    bar: { borderRadius: 6, horizontal: true, barHeight: '50%', distributed: true }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val + " kg",
                    style: { colors: ['#fff'], fontSize: '12px' },
                    offsetX: 0
                },
                xaxis: {
                    categories: {!! json_encode($chartLabels) !!},
                    labels: { style: { fontSize: '12px', fontWeight: 600 } }
                },
                colors: ['#F43F5E', '#F59E0B', '#10B981', '#8B5CF6', '#3B82F6'],
                grid: { show: false },
                legend: { show: false },
                tooltip: { theme: 'light', y: { formatter: (val) => val + " kg" } }
            };
            new ApexCharts(document.querySelector("#topSampahChart"), options).render();
        });
    </script>

    <style>
        .custom-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #f3f4f6;
            border-radius: 10px;
        }

        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #e5e7eb;
        }
    </style>
</x-admin-layout>