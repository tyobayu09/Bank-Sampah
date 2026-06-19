<x-admin-layout>
    <div class="w-full max-w-xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Data Siswa</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-4"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_siswa" class="block text-sm font-medium text-gray-700">Nama Siswa</label>
                <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label for="nisn" class="block text-sm font-medium text-gray-700">NIPD</label>
                <input type="number" name="nisn" id="nisn" value="{{ old('nisn', $siswa->nisn) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
                <p class="mt-1 text-xs text-red-500">
                    Peringatan: Mengubah Tanggal Lahir akan mereset Password siswa menjadi tanggal lahir baru (Format:
                    ddmmyyyy).
                </p>
            </div>

            <div>
                <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label for="nama_sekolah" class="block text-sm font-medium text-gray-700">Nama Lembaga Sekolah</label>
                <input type="text" name="nama_sekolah" id="nama_sekolah"
                    value="{{ old('nama_sekolah', $siswa->nama_sekolah) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required placeholder="Contoh: SD Negeri 1 Jakarta">
            </div>

            <div>
                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
                    <option value="Laki-laki" @if(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki') selected
                    @endif>Laki-laki</option>
                    <option value="Perempuan" @if(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan') selected
                    @endif>Perempuan</option>
                </select>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <input type="text" name="alamat" id="alamat" value="{{ old('alamat', $siswa->alamat) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label for="foto" class="block text-sm font-medium text-gray-700">Foto Siswa / File (Opsional)</label>
                <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,.gif,.pdf"
                    class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:bg-gray-100 file:text-gray-600 hover:file:bg-gray-200">
                <p class="mt-1 text-xs text-gray-500">Tipe file: JPG, PNG, PDF. Maks 10MB.</p>
            </div>

            @if ($siswa->foto)
                <div class="mt-2">
                    <p class="text-xs text-gray-600">File saat ini:</p>
                    @if (Str::endsWith($siswa->foto, ['.pdf']))
                        <a href="{{ asset('storage/' . $siswa->foto) }}" target="_blank"
                            class="text-sm text-blue-600 underline">
                            Lihat PDF ({{ basename($siswa->foto) }})
                        </a>
                    @else
                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto"
                            class="h-20 w-20 rounded-full object-cover border">
                    @endif
                </div>
            @endif

            <hr class="my-4">

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('siswa.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>