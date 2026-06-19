<x-admin-layout>
    {{-- Styling Khusus untuk Pagination Hijau --}}
    <style>
        nav[role="navigation"] .relative.inline-flex.items-center {
            border-color: #E5E7EB !important;
            color: #374151 !important;
        }

        nav[role="navigation"] span[aria-current="page"]>span {
            background-color: #10B981 !important;
            color: white !important;
            border-color: #10B981 !important;
        }

        nav[role="navigation"] a:hover {
            background-color: #ECFDF5 !important;
            color: #059669 !important;
        }

        @media (max-width: 640px) {
            nav[role="navigation"] div:first-child {
                display: none;
            }
        }
    </style>

    <div class="min-h-screen bg-gray-50 p-6">

        {{-- HEADER --}}
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Transaksi</h1>
                <p class="text-gray-500 text-sm mt-1">
                    Memantau arus kas dan riwayat transaksi sistem.
                </p>
            </div>
        </div>

        {{-- FILTER & TABEL DATA --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="mb-6 border-b border-gray-100 pb-6">
                <form method="GET" action="{{ route('laporan.index') }}"
                    class="flex flex-col md:flex-row gap-4 items-end">

                    {{-- Filter Tanggal --}}
                    <div class="w-full md:w-auto flex flex-col md:flex-row gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full md:w-40 rounded-lg border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 text-sm transition-all shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full md:w-40 rounded-lg border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 text-sm transition-all shadow-sm">
                        </div>
                    </div>

                    {{-- Tombol Filter --}}
                    <button type="submit"
                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-md transition-all active:scale-95 h-[42px] flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filter
                    </button>

                    {{-- TOMBOL CETAK PDF --}}
                    <a href="{{ route('laporan.cetak', ['start_date' => request('start_date'), 'end_date' => request('end_date'), 'search' => request('search')]) }}"
                        target="_blank"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-md transition-all active:scale-95 h-[42px] flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Cetak PDF
                    </a>

                    {{-- Pencarian --}}
                    <div class="md:ml-auto w-full md:w-auto">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Pencarian</label>
                        <div class="relative group">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama pelaku..."
                                class="w-full md:w-64 rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-200 focus:ring text-sm pl-9 transition-all shadow-sm group-hover:border-emerald-400">
                            <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto mb-4 border border-gray-100 rounded-lg">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-200">
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider text-center"
                                width="5%">No</th>
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider">Waktu</th>
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider">Pelaku</th>
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider">Jenis</th>
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider">Keterangan
                            </th>
                            <th class="px-4 py-4 font-bold text-gray-600 uppercase text-xs tracking-wider text-right">
                                Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($riwayatGabungan as $index => $log)
                            <tr class="hover:bg-emerald-50/30 transition-colors group">
                                <td class="px-4 py-3 text-center text-gray-500 text-xs">
                                    {{ $riwayatGabungan->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">
                                    <div class="font-medium">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-bold text-gray-700 uppercase text-xs tracking-wide">
                                    {{ $log->pelaku }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($log->arus == 'masuk')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Setor Sampah
                                        </span>
                                    @elseif($log->arus == 'keluar')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            Belanja Siswa
                                        </span>
                                    @elseif($log->arus == 'masuk_kas')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Jual ke Pengepul
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Restok Sekolah
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-600 truncate max-w-[200px]" title="{{ $log->keterangan }}">
                                    {{ $log->keterangan }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-gray-800">
                                    Rp {{ number_format(abs($log->nominal), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 text-sm italic">Belum ada data transaksi.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                <div class="text-xs text-gray-500 hidden md:block">
                    Menampilkan <span class="font-bold">{{ $riwayatGabungan->firstItem() }}</span> sampai <span
                        class="font-bold">{{ $riwayatGabungan->lastItem() }}</span> dari <span
                        class="font-bold">{{ $riwayatGabungan->total() }}</span> data
                </div>
                <div class="w-full md:w-auto">
                    {{ $riwayatGabungan->appends(request()->query())->links() }}
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>