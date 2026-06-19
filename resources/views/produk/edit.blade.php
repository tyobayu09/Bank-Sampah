<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Edit Data Barang</h2>
            <p class="text-sm text-gray-500">Ubah nama atau harga jual barang.</p>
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

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_produk" class="block text-sm font-bold text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk"
                    value="{{ old('nama_produk', $produk->nama_produk) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>

            <div>
                <label for="harga" class="block text-sm font-bold text-gray-700 mb-1">Harga Jual (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                    <input type="number" name="harga" id="harga" value="{{ old('harga', $produk->harga) }}"
                        class="w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>
            </div>

            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <label class="block text-sm font-bold text-yellow-800 mb-1">Stok Saat Ini</label>
                <div class="flex items-center gap-4">
                    <input type="text" value="{{ $produk->stok }} pcs" disabled
                        class="w-24 bg-gray-100 border-gray-300 text-gray-500 rounded-lg shadow-sm cursor-not-allowed font-bold text-center">

                    <div class="text-sm text-gray-600">
                        Ingin menambah stok? <br>
                        <a href="{{ route('restok.create') }}" class="text-blue-600 font-bold hover:underline">
                            Pergi ke menu Belanja Stok &rarr;
                        </a>
                    </div>
                </div>
                <p class="text-xs text-yellow-700 mt-2">
                    *Stok tidak bisa diedit manual di sini agar Laporan Keuangan tetap akurat (tercatat sebagai
                    pengeluaran).
                </p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('produk.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>