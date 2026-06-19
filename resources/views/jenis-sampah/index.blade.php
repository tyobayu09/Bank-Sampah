<x-admin-layout>

    {{-- Styling Khusus Pagination (Tema Hijau) --}}
    <style>
        /* Container Pagination */
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Tombol Default */
        nav[role="navigation"] .relative.inline-flex.items-center {
            background-color: white !important;
            border: 1px solid #E5E7EB !important;
            color: #374151 !important;
            border-radius: 0.75rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 600;
            font-size: 0.875rem;
            margin: 0 4px;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }

        /* Tombol Aktif */
        nav[role="navigation"] span[aria-current="page"]>span {
            background-color: #10B981 !important;
            color: white !important;
            border-color: #10B981 !important;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
        }

        /* Hover State */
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

        {{-- HEADER: JUDUL & PENCARIAN --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">

            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Jenis & Harga Sampah</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola kategori sampah dan harga beli dari siswa.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <form action="{{ route('jenis-sampah.index') }}" method="GET" class="relative group w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm shadow-sm transition-all"
                        placeholder="Cari jenis sampah...">
                </form>

                <a href="{{ route('jenis-sampah.create') }}"
                    class="inline-flex justify-center items-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-0.5 active:scale-95 group whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Baru
                </a>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center gap-3 shadow-sm">
                <div class="bg-white p-1 rounded-full text-emerald-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold text-sm">{{ session('error') }}</span>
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
                                Jenis Sampah
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Harga Beli / Kg
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Stok Gudang
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-40">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($daftar_sampah as $index => $sampah)
                            <tr class="hover:bg-gray-50 transition-colors">
                                {{-- Kolom No --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                    {{ $daftar_sampah->firstItem() + $index }}
                                </td>

                                {{-- Kolom Nama --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-800">{{ $sampah->nama_jenis }}</div>
                                </td>

                                {{-- Kolom Harga --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-emerald-600 font-mono">
                                        Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}
                                    </div>
                                </td>

                                {{-- Kolom Stok --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold {{ $sampah->total_berat > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                        {{ $sampah->total_berat }} kg
                                    </span>
                                </td>

                                {{-- Kolom Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex justify-center items-center gap-3">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('jenis-sampah.edit', $sampah->id) }}"
                                            class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                                            title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.536L16.732 3.732z" />
                                            </svg>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('jenis-sampah.destroy', $sampah->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus {{ $sampah->nama_jenis }}? Data stok akan hilang.');"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                                title="Hapus Data">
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
                                            class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <h3 class="text-gray-900 font-bold text-lg">Tidak ada data jenis sampah</h3>
                                        <p class="text-gray-500 text-sm mt-1 max-w-sm mx-auto">
                                            @if(request('search'))
                                                Pencarian "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                            @else
                                                Belum ada data jenis sampah. Silakan tambahkan data baru.
                                            @endif
                                        </p>
                                        @if(!request('search'))
                                            <a href="{{ route('jenis-sampah.create') }}"
                                                class="mt-4 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors">
                                                Tambah Data
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if(method_exists($daftar_sampah, 'hasPages') && $daftar_sampah->hasPages())
            <div class="mt-8 pb-8">
                {{ $daftar_sampah->links() }}

                <div class="text-center text-xs text-gray-400 mt-4 font-medium uppercase tracking-wide">
                    Menampilkan {{ $daftar_sampah->firstItem() }} - {{ $daftar_sampah->lastItem() }} dari total
                    {{ $daftar_sampah->total() }} Data
                </div>
            </div>
        @endif

    </div>
</x-admin-layout>