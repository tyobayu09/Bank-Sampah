<x-admin-layout>
    <div class="space-y-8">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Penjualan ke Pengepul</h2>
                <p class="text-gray-500 text-sm">Jual stok sampah yang ada di gudang untuk menambah kas.</p>
            </div>
            {{-- <div class="bg-green-100 text-green-800 px-6 py-3 rounded-xl border border-green-200 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider">Total Kas Masuk</p>
                <p class="text-2xl font-extrabold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div> --}}
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r">{{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-yellow-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Stok Gudang Siap Jual
                </h3>

                <button id="btn-bulk-sell" onclick="submitBulkSell()" disabled
                    class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-bold shadow transition-all flex items-center opacity-50 cursor-not-allowed">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Jual Item Terpilih (<span id="count-selected">0</span>)
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-4 py-3 text-left w-10">
                                <input type="checkbox" id="select-all"
                                    class="rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Jenis Sampah</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Total Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Estimasi Nilai
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($stokSiapJual as $stok)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4">
                                    <input type="checkbox" name="ids[]" value="{{ $stok->id }}"
                                        class="select-item rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $stok->nama_jenis }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        {{ $stok->total_berat }} kg
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">
                                    Rp {{ number_format($stok->total_berat * $stok->harga_per_kg, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('penjualan.create', ['sampah_id' => $stok->id]) }}"
                                        class="text-green-600 hover:text-green-800 font-bold text-sm">Jual Satuan</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">
                                    Gudang kosong. Belum ada stok yang bisa dijual.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-bold text-gray-800">Riwayat Transaksi Penjualan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pengepul</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Berat</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Harga Deal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Total Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayatPenjualan as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal_jual)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $item->nama_pengepul }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $item->jenisSampah->nama_jenis ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $item->berat }} kg
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}/kg
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-green-600">
                                    + Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">
                                    Belum ada riwayat penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('select-all');
        const items = document.querySelectorAll('.select-item');
        const btnBulk = document.getElementById('btn-bulk-sell');
        const countSpan = document.getElementById('count-selected');

        function updateButton() {
            const count = document.querySelectorAll('.select-item:checked').length;
            countSpan.innerText = count;

            if (count > 0) {
                // Aktifkan Tombol (Hapus opacity, aktifkan pointer)
                btnBulk.disabled = false;
                btnBulk.classList.remove('opacity-50', 'cursor-not-allowed');
                btnBulk.classList.add('hover:bg-green-700', 'active:scale-95');
            } else {
                // Matikan Tombol
                btnBulk.disabled = true;
                btnBulk.classList.add('opacity-50', 'cursor-not-allowed');
                btnBulk.classList.remove('hover:bg-green-700', 'active:scale-95');
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                items.forEach(item => item.checked = this.checked);
                updateButton();
            });
        }

        items.forEach(item => {
            item.addEventListener('change', updateButton);
        });

        function submitBulkSell() {
            const selected = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
            if (selected.length === 0) return;
            window.location.href = "{{ route('penjualan.create-bulk') }}?ids=" + selected.join(',');
        }
    </script>
</x-admin-layout>