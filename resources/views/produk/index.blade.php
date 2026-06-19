<x-admin-layout>

    {{-- CSS Khusus Pagination (Tema Emerald/Hijau) --}}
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
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 500;
            font-size: 0.875rem;
            margin: 0 4px;
            transition: all 0.2s;
        }

        /* Tombol Aktif */
        nav[role="navigation"] span[aria-current="page"]>span {
            background-color: #10B981 !important;
            color: white !important;
            border-color: #10B981 !important;
        }

        /* Hover */
        nav[role="navigation"] a:hover {
            background-color: #ECFDF5 !important;
            color: #059669 !important;
            border-color: #A7F3D0 !important;
        }
    </style>

    <div class="min-h-screen bg-gray-50/50 p-6">

        {{-- HEADER: JUDUL & PENCARIAN --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Katalog Koperasi</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola data harga dan stok barang.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <form action="{{ route('produk.index') }}" method="GET" class="relative w-full sm:w-64 group">
                    <input type="text" name="cari" value="{{ request('cari') }}"
                        class="w-full pl-10 pr-10 py-2 rounded-lg border border-gray-300 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-sm transition-all"
                        placeholder="Cari barang...">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5 group-focus-within:text-emerald-500 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    @if(request('cari'))
                        <a href="{{ route('produk.index') }}"
                            class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500 transition-colors"
                            title="Hapus Pencarian">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </form>

                <a href="{{ route('produk.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transition-all whitespace-nowrap gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 flex-shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        {{-- TABEL DATA --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-16">
                                No
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Nama Produk
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Harga Jual
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Stok
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-48">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($daftar_produk as $index => $produk)
                            <tr class="hover:bg-gray-50 transition-colors">
                                {{-- Kolom No (Memperhitungkan Pagination) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                    {{ $daftar_produk->firstItem() + $index }}
                                </td>

                                {{-- Kolom Nama Produk --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-800">{{ $produk->nama_produk }}</div>
                                </td>

                                {{-- Kolom Harga --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-emerald-600 font-mono">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </div>
                                </td>

                                {{-- Kolom Stok (Badge Logic) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($produk->stok == 0)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                            Habis
                                        </span>
                                    @elseif($produk->stok < 10)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                            Sisa {{ $produk->stok }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                            {{ $produk->stok }} Pcs
                                        </span>
                                    @endif
                                </td>

                                {{-- Kolom Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex justify-center items-center gap-2">
                                        {{-- Tombol Restok --}}
                                        <a href="{{ route('restok.create') }}"
                                            class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-600 hover:text-white transition-all"
                                            title="Restok Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('produk.edit', $produk->id) }}"
                                            class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all"
                                            title="Edit Produk">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.536L16.732 3.732z" />
                                            </svg>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $produk->nama_produk }}?');"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all"
                                                title="Hapus Produk">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <h3 class="text-gray-900 font-medium">Tidak ada data produk</h3>
                                        <p class="text-gray-500 text-sm mt-1">
                                            @if(request('cari'))
                                                Pencarian "<strong>{{ request('cari') }}</strong>" tidak ditemukan.
                                            @else
                                                Silakan tambah data produk baru.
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

        {{-- PAGINATION --}}
        @if(method_exists($daftar_produk, 'hasPages') && $daftar_produk->hasPages())
            <div class="mt-6">
                {{ $daftar_produk->links() }}

                <div class="text-center text-xs text-gray-400 mt-3">
                    Menampilkan data ke {{ $daftar_produk->firstItem() }} sampai {{ $daftar_produk->lastItem() }} dari total
                    {{ $daftar_produk->total() }}
                </div>
            </div>
        @endif

    </div>
</x-admin-layout>