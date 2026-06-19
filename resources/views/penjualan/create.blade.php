<x-admin-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="w-full max-w-2xl mx-auto bg-white rounded-xl shadow-lg border border-gray-100 p-8">

        <div class="mb-6 pb-6 border-b border-gray-100">
            <h2 class="text-2xl font-bold text-gray-800">Form Penjualan Stok</h2>
            <p class="text-gray-500 text-sm mt-1">Catat transaksi penjualan sampah ke pengepul.</p>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-5 mb-6 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-xs font-bold text-blue-500 uppercase tracking-wide">Barang yang dijual</p>
                <p class="text-xl font-bold text-blue-800 mt-1">{{ $sampah->nama_jenis }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-blue-500 uppercase tracking-wide">Stok Tersedia</p>
                <p class="text-3xl font-extrabold text-blue-800 mt-1">
                    <span id="max-stok">{{ $sampah->total_berat }}</span>
                    <span class="text-sm font-normal text-blue-600">kg</span>
                </p>
            </div>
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

        <form id="form-jual" action="{{ route('penjualan.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="jenis_sampah_id" value="{{ $sampah->id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_jual" value="{{ date('Y-m-d') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Pengepul</label>
                    <input type="text" id="nama_pengepul" name="nama_pengepul"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                        placeholder="Contoh: UD. Rejeki" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Berat Dijual (Kg)</label>
                <div class="relative">
                    <input type="number" step="0.01" id="berat" name="berat"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 text-lg font-medium pl-4"
                        placeholder="0.0" required>
                    <div
                        class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-500 font-bold">
                        kg</div>
                </div>
                <p id="stok-error" class="text-red-500 text-xs mt-1 hidden font-bold">⚠️ Berat melebihi stok gudang!</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Harga Jual ke Pengepul (per Kg)</label>
                <div class="relative">
                    <div
                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500 font-bold">
                        Rp</div>
                    <input type="number" id="harga" name="harga_jual_per_kg"
                        class="w-full pl-12 border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 text-lg font-medium"
                        placeholder="Contoh: 3500" required>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex justify-between items-center">
                <span class="text-sm font-bold text-gray-600 uppercase">Estimasi Pendapatan:</span>
                <span class="text-2xl font-extrabold text-green-600" id="grand-total">Rp 0</span>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-3 border-t border-gray-100 mt-6">
                <a href="{{ route('penjualan.index') }}"
                    class="px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
                <button type="button" onclick="confirmSell()" id="btn-submit"
                    class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-lg transition-all transform hover:-translate-y-1 font-bold">
                    Konfirmasi Penjualan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const beratInput = document.getElementById('berat');
            const hargaInput = document.getElementById('harga');
            const totalEl = document.getElementById('grand-total');
            const stokError = document.getElementById('stok-error');
            const btnSubmit = document.getElementById('btn-submit');
            const form = document.getElementById('form-jual');

            const maxStok = parseFloat(document.getElementById('max-stok').innerText);

            // 1. Fungsi Hitung & Validasi Realtime
            function updateCalculation() {
                const berat = parseFloat(beratInput.value) || 0;
                const harga = parseFloat(hargaInput.value) || 0;
                const total = berat * harga;

                // Update Teks Total
                totalEl.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

                // Validasi Stok
                if (berat > maxStok) {
                    stokError.classList.remove('hidden');
                    beratInput.classList.add('border-red-500', 'ring-red-500');
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    stokError.classList.add('hidden');
                    beratInput.classList.remove('border-red-500', 'ring-red-500');
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            beratInput.addEventListener('input', updateCalculation);
            hargaInput.addEventListener('input', updateCalculation);

            // 2. Fungsi Konfirmasi SweetAlert
            window.confirmSell = function () {
                const namaPengepul = document.getElementById('nama_pengepul').value;
                const berat = parseFloat(beratInput.value) || 0;
                const harga = parseFloat(hargaInput.value) || 0;
                const total = berat * harga;

                // Validasi Kosong
                if (!namaPengepul || berat <= 0 || harga <= 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap',
                        text: 'Mohon lengkapi nama pengepul, berat, dan harga jual.',
                        confirmButtonColor: '#F59E0B'
                    });
                    return;
                }

                // Konfirmasi
                Swal.fire({
                    title: 'Konfirmasi Penjualan',
                    html: `
                        <div class="text-left bg-green-50 p-4 rounded-lg border border-green-200 text-sm">
                            <div class="mb-2"><strong>Pengepul:</strong> ${namaPengepul}</div>
                            <div class="mb-2"><strong>Barang:</strong> {{ $sampah->nama_jenis }} (${berat} kg)</div>
                            <hr class="border-green-200 my-2">
                            <div class="flex justify-between text-green-700 font-bold text-lg">
                                <span>Total Masuk Kas:</span> 
                                <span>Rp ${new Intl.NumberFormat('id-ID').format(total)}</span>
                            </div>
                        </div>
                        <p class="mt-4 text-gray-500 text-xs">Pastikan uang tunai sudah diterima dari pengepul.</p>
                    `,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#10B981',
                    cancelButtonColor: '#9CA3AF',
                    confirmButtonText: 'Ya, Simpan Data!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    </script>
</x-admin-layout>