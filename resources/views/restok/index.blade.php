<x-admin-layout>

    {{-- CSS Khusus Pagination (Tema Hijau) --}}
    <style>
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        nav[role="navigation"] .relative.inline-flex.items-center {
            background-color: white !important;
            border: 1px solid #E5E7EB !important;
            color: #374151 !important;
            border-radius: 0.75rem !important;
            /* Rounded-xl */
            padding: 0.5rem 1rem !important;
            font-weight: 600;
            font-size: 0.875rem;
            margin: 0 4px;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }

        nav[role="navigation"] span[aria-current="page"]>span {
            background-color: #10B981 !important;
            /* Emerald-500 */
            color: white !important;
            border-color: #10B981 !important;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
        }

        nav[role="navigation"] a:hover {
            background-color: #ECFDF5 !important;
            color: #059669 !important;
            border-color: #A7F3D0 !important;
            transform: translateY(-2px);
        }

        @media (max-width: 640px) {
            nav[role="navigation"] div:first-child {
                display: none;
            }
        }
    </style>

    <div class="min-h-screen bg-gray-50/50 p-6">

        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Riwayat Belanja Stok</h2>
                <p class="text-gray-500 text-sm mt-1">Daftar pengeluaran kas untuk membeli barang koperasi.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">

                <form action="{{ route('restok.index') }}" method="GET" class="relative w-full sm:w-64 group">
                    <input type="text" name="cari" value="{{ request('cari') }}"
                        class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-gray-200 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-sm transition-all group-hover:border-emerald-300"
                        placeholder="Cari barang...">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3 group-focus-within:text-emerald-500 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    @if(request('cari'))
                        <a href="{{ route('restok.index') }}"
                            class="absolute right-3 top-3 text-gray-400 hover:text-red-500 transition-colors"
                            title="Hapus Pencarian">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </form>

                <a href="{{ route('restok.create') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-0.5 active:scale-95 group whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Belanja Baru
                </a>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center gap-3 shadow-sm animate-pulse">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Tanggal</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Nama Barang
                            </th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs text-center">
                                Jumlah Masuk</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Harga Beli
                            </th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs text-right">
                                Total Keluar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayat as $item)
                            <tr class="hover:bg-emerald-50/30 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-medium">
                                    {{ \Carbon\Carbon::parse($item->tanggal_belanja)->format('d M Y') }}
                                    <span
                                        class="text-xs text-gray-400 block font-normal">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                        WIB</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="font-bold text-gray-800 text-base group-hover:text-emerald-600 transition-colors">
                                        {{ $item->produk->nama_produk }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold text-emerald-700 bg-emerald-100 border border-emerald-200">
                                        + {{ $item->jumlah }} Pcs
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    Rp {{ number_format($item->harga_beli_satuan, 0, ',', '.') }} <span
                                        class="text-xs text-gray-400">/pcs</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span class="text-rose-600 font-extrabold text-base bg-rose-50 px-3 py-1 rounded-lg">
                                        - Rp {{ number_format($item->total_pengeluaran, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-800">Belum ada riwayat belanja</h3>
                                        <p class="text-gray-500 text-sm mt-1">
                                            @if(request('cari'))
                                                Tidak ditemukan data dengan kata kunci "<strong>{{ request('cari') }}</strong>".
                                            @else
                                                Mulai belanja stok barang untuk mengisi inventaris koperasi.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($riwayat, 'hasPages') && $riwayat->hasPages())
            <div class="mt-8 pb-8">
                {{ $riwayat->links() }}

                <div class="text-center text-xs text-gray-400 mt-4 font-medium uppercase tracking-wide">
                    Menampilkan {{ $riwayat->firstItem() }} - {{ $riwayat->lastItem() }} dari total {{ $riwayat->total() }}
                    Transaksi
                </div>
            </div>
        @endif

    </div>
</x-admin-layout>