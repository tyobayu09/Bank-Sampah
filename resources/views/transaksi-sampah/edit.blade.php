<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-6">Edit Transaksi Sampah</h2>

        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 w-0 flex-1 pt-0.5">
                    <p class="text-sm font-medium text-blue-800">
                        Editing Transaksi: <strong>{{ $transaksi->siswa->nama_siswa }}</strong>
                    </p>
                    <p class="mt-1 text-xs text-blue-600">
                        Mengubah data ini akan otomatis menghitung ulang dan menyesuaikan saldo siswa saat ini.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="jenis_sampah_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Sampah</label>
                <select name="jenis_sampah_id" id="jenis_sampah_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
                    @foreach ($daftar_jenis_sampah as $jenis)
                        <option value="{{ $jenis->id }}" @if($transaksi->jenis_sampah_id == $jenis->id) selected @endif>
                            {{ $jenis->nama_jenis }} (Rp {{ number_format($jenis->harga_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="berat" class="block text-sm font-medium text-gray-700 mb-1">Berat (kg)</label>
                <input type="number" step="0.01" name="berat" id="berat" value="{{ $transaksi->berat }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                <a href="{{ route('transaksi.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>