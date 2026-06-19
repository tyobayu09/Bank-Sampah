<x-admin-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-5xl mx-auto">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Konfirmasi Penjualan</h2>
                <p class="text-gray-500 mt-1">Pastikan data berat dan harga jual sudah sesuai kesepakatan.</p>
            </div>
            <div class="text-right">
                <span class="bg-green-100 text-green-800 text-sm font-bold px-4 py-2 rounded-full shadow-sm">
                    {{ $items->count() }} Jenis Sampah Dipilih
                </span>
            </div>
        </div>

        <form id="form-jual" action="{{ route('penjualan.store-bulk') }}" method="POST" class="space-y-8">
            @csrf

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Data Pembeli (Pengepul)
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Nama Pengepul</label>
                        <input type="text" id="nama_pengepul" name="nama_pengepul" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4" placeholder="Contoh: Pak Budi (UD Maju Jaya)" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_jual" value="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4" required>
                    </div>
                </div>
            </div>

            <div class="space-y-4" id="items-container">
                <div class="flex justify-between items-end">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Rincian Barang
                    </h3>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 uppercase font-bold">Estimasi Total Pendapatan</p>
                        <p class="text-2xl font-extrabold text-green-600" id="grand-total">Rp 0</p>
                    </div>
                </div>

                @foreach ($items as $index => $item)
                    <div class="item-row bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden hover:shadow-md transition-shadow">
                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                        
                        <div class="absolute top-0 right-0 bg-yellow-50 text-yellow-700 text-xs font-bold px-3 py-1 rounded-bl-xl">
                            Stok Gudang: <span class="max-stok">{{ $item->total_berat }}</span> kg
                        </div>

                        <div class="flex flex-col md:flex-row gap-6 items-start md:items-center">
                            
                            <div class="w-full md:w-1/3">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Jenis Sampah</p>
                                <p class="text-xl font-bold text-gray-800 item-name">{{ $item->nama_jenis }}</p>
                            </div>

                            <div class="w-full md:w-1/3">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Berat Dijual (kg)</label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="items[{{ $index }}][berat]" 
                                           class="input-berat w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 pl-4 pr-10 font-bold text-gray-800"
                                           max="{{ $item->total_berat }}" value="{{ $item->total_berat }}" required>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">kg</div>
                                </div>
                            </div>

                            <div class="w-full md:w-1/3">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Harga Jual /kg</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 text-sm">Rp</div>
                                    <input type="number" name="items[{{ $index }}][harga]" 
                                           class="input-harga w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 pl-10 font-bold text-gray-800"
                                           placeholder="0" required>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-6 border-t border-gray-200 flex justify-end space-x-4">
                <a href="{{ route('penjualan.index') }}" class="px-6 py-3 bg-gray-100 text-gray-600 font-medium rounded-xl hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="button" onclick="confirmSell()" class="px-8 py-3 bg-green-600 text-white font-bold rounded-xl shadow-lg hover:bg-green-700 hover:shadow-xl transition-all transform hover:-translate-y-1 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Konfirmasi Penjualan
                </button>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const grandTotalEl = document.getElementById('grand-total');
            const form = document.getElementById('form-jual');

            // 1. Fungsi Hitung Total Realtime
            function calculateTotal() {
                let total = 0;
                const rows = container.querySelectorAll('.item-row');
                
                rows.forEach(row => {
                    const berat = parseFloat(row.querySelector('.input-berat').value) || 0;
                    const harga = parseFloat(row.querySelector('.input-harga').value) || 0;
                    total += (berat * harga);
                });

                grandTotalEl.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
                return total;
            }

            // Pasang event listener di setiap input
            container.addEventListener('input', calculateTotal);
            
            // Jalankan sekali di awal
            calculateTotal();

            // 2. Fungsi Konfirmasi SweetAlert
            window.confirmSell = function() {
                const namaPengepul = document.getElementById('nama_pengepul').value;
                const totalPendapatan = calculateTotal();
                
                // Validasi Sederhana
                if(!namaPengepul) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap',
                        text: 'Mohon isi nama pengepul terlebih dahulu.',
                        confirmButtonColor: '#F59E0B'
                    });
                    return;
                }

                if(totalPendapatan <= 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Harga Belum Diisi',
                        text: 'Mohon isi harga jual untuk menghitung total pendapatan.',
                        confirmButtonColor: '#F59E0B'
                    });
                    return;
                }

                // Validasi Stok (Client Side)
                let stokValid = true;
                const rows = container.querySelectorAll('.item-row');
                rows.forEach(row => {
                    const berat = parseFloat(row.querySelector('.input-berat').value) || 0;
                    const maxStok = parseFloat(row.querySelector('.max-stok').innerText) || 0;
                    const nama = row.querySelector('.item-name').innerText;

                    if(berat > maxStok) {
                        stokValid = false;
                        Swal.fire({
                            icon: 'error',
                            title: 'Stok Tidak Cukup!',
                            text: `Berat jual untuk ${nama} melebihi stok gudang (${maxStok} kg).`,
                            confirmButtonColor: '#EF4444'
                        });
                    }
                });

                if(!stokValid) return;

                // Tampilkan Konfirmasi
                Swal.fire({
                    title: 'Proses Penjualan?',
                    html: `
                        <div class="text-left bg-gray-50 p-4 rounded-lg border border-gray-200 text-sm">
                            <div class="flex justify-between mb-2"><span>Pengepul:</span> <strong>${namaPengepul}</strong></div>
                            <hr class="border-gray-200 my-2">
                            <div class="flex justify-between text-green-600 font-bold text-lg">
                                <span>Total Masuk Kas:</span> 
                                <span>Rp ${new Intl.NumberFormat('id-ID').format(totalPendapatan)}</span>
                            </div>
                        </div>
                        <p class="mt-4 text-gray-500 text-sm">Stok gudang akan berkurang dan kas sekolah akan bertambah.</p>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10B981', // Hijau
                    cancelButtonColor: '#9CA3AF',
                    confirmButtonText: 'Ya, Jual Sekarang!',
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