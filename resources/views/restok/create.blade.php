<x-admin-layout>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        /* Mengatur tinggi dan padding container Select2 agar mirip input Tailwind */
        .select2-container .select2-selection--single {
            height: 42px !important;
            /* Sesuaikan tinggi */
            border-color: #d1d5db !important;
            /* gray-300 */
            border-radius: 0.5rem !important;
            /* rounded-lg */
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        /* Warna outline saat fokus (mirip ring-blue-500) */
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 1px #3b82f6 !important;
        }
    </style>

    <div class="w-full max-w-xl mx-auto bg-white rounded-xl shadow-lg border border-gray-100 p-8">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Belanja Stok Koperasi</h2>
            <p class="text-sm text-gray-500 mt-1">
                Catat pembelian barang dagangan.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('restok.store') }}" method="POST" class="space-y-6" x-data="{ 
            harga: '', 
            jumlah: '', 
            total() { return (this.harga * this.jumlah) || 0; } 
        }">
            @csrf

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Belanja</label>
                <input type="date" name="tanggal_belanja" value="{{ date('Y-m-d') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Produk yang Dibeli</label>
                <select name="produk_id" id="select-produk" class="w-full" required>
                    <option value="">-- Cari atau Pilih Produk --</option>
                    @foreach ($produks as $produk)
                        <option value="{{ $produk->id }}">
                            {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">*Ketik nama produk di kotak untuk mencari.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah (Pcs)</label>
                    <input type="number" name="jumlah" x-model="jumlah"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="50" required min="1">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga_beli_satuan" x-model="harga"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="2500" required min="0">
                </div>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex justify-between items-center">
                <span class="text-sm font-medium text-blue-800">Total Kas Keluar:</span>
                <span class="text-xl font-bold text-red-600"
                    x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total())">Rp 0</span>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('restok.index') }}"
                    class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium">Batal</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-bold shadow-md hover:scale-105 transition">
                    Simpan & Bayar
                </button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            // Aktifkan Select2 pada elemen dengan ID 'select-produk'
            $('#select-produk').select2({
                placeholder: "-- Cari atau Pilih Produk --",
                allowClear: true,
                width: '100%' // Penting agar responsif
            });
        });
    </script>
</x-admin-layout>