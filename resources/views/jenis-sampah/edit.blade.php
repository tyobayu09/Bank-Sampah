<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Harga Sampah</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jenis-sampah.update', $sampah->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT') <div>
                <label for="nama_jenis" class="block text-sm font-medium text-gray-700">Nama Jenis Sampah</label>
                <input type="text" name="nama_jenis" id="nama_jenis"
                    value="{{ old('nama_jenis', $sampah->nama_jenis) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label for="harga_per_kg" class="block text-sm font-medium text-gray-700">Harga per KG (Rp)</label>
                <input type="number" name="harga_per_kg" id="harga_per_kg"
                    value="{{ old('harga_per_kg', $sampah->harga_per_kg) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('jenis-sampah.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Harga
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>