<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Form Koperasi Sekolah</h2>
        <p class="text-gray-600 mb-4">Gunakan saldo siswa untuk membeli produk koperasi.</p>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('koperasi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="siswa_id" class="block text-sm font-medium text-gray-700">Pilih Siswa</label>
                <select id="siswa_id" name="siswa_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($daftar_siswa as $siswa)
                        <option value="{{ $siswa->id }}" @if(old('siswa_id') == $siswa->id) selected @endif>
                            {{ $siswa->nama_siswa }} (Saldo: Rp {{ number_format($siswa->saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="produk_id" class="block text-sm font-medium text-gray-700">Pilih Produk</label>
                <select id="produk_id" name="produk_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($daftar_produk as $produk)
                        <option value="{{ $produk->id }}" @if(old('produk_id') == $produk->id) selected @endif>
                            {{ $produk->nama_produk }} (Harga: Rp {{ number_format($produk->harga, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah Beli</label>
                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required min="1">
            </div>

            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Beli Produk
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>