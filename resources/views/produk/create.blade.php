<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Katalog Barang</h2>
            <p class="text-sm text-gray-500">Daftarkan jenis barang baru. Stok awal akan otomatis 0.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-r">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_produk" class="block text-sm font-bold text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                    required placeholder="Contoh: Buku Tulis Sidu 38 Lembar">
            </div>

            <div>
                <label for="harga" class="block text-sm font-bold text-gray-700 mb-1">Harga Jual ke Siswa (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                    <input type="number" name="harga" id="harga" value="{{ old('harga') }}"
                        class="w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                        required placeholder="3000">
                </div>
            </div>

            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-sm text-yellow-800">
                <p><strong>Catatan:</strong> Setelah barang ini ditambahkan, silakan masuk ke menu <strong>"Belanja
                        Stok"</strong> untuk membeli/mengisi stok agar tercatat dalam pengeluaran kas.</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('produk.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold shadow-md">
                    Simpan Katalog
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>