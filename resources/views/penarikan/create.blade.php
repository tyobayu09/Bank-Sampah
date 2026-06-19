<x-admin-layout>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Custom Scrollbar */
        .custom-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        /* Select2 Styling */
        .select2-container .select2-selection--single {
            height: 45px !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.75rem !important;
            display: flex;
            align-items: center;
            background-color: #ffffff;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 10px !important;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .item-anim {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>

    <div class="max-w-[1600px] mx-auto p-4 lg:p-6">

        <div class="flex flex-col lg:flex-row gap-6 mb-10 h-[85vh] lg:h-[800px]">

            <div class="flex-1 flex flex-col bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-6 bg-gradient-to-r from-emerald-500 to-teal-500 shrink-0">
                    <div class="flex justify-between items-center text-white">
                        <div>
                            <h1 class="text-2xl font-bold">Katalog Barang Koperasi</h1>
                            <p class="text-emerald-50 text-sm opacity-90">Klik nama barang untuk masuk keranjang.</p>
                        </div>
                        {{-- <div
                            class="hidden sm:block px-3 py-1 bg-white/20 rounded-full text-xs font-semibold backdrop-blur-md border border-white/30">
                            Fast Mode Active ⚡
                        </div> --}}
                    </div>

                    <div class="mt-6 relative">
                        <input type="text" id="search-product" placeholder="Cari nama barang..."
                            class="w-full pl-12 pr-4 py-3 rounded-xl border-none text-gray-700 bg-white/95 shadow-lg shadow-emerald-900/10 focus:ring-2 focus:ring-white placeholder-gray-400 text-sm transition-all">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-6 custom-scroll bg-gray-50/50">
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3" id="product-grid">
                        @foreach ($daftar_produk as $produk)
                            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:border-emerald-500 hover:shadow-md hover:bg-emerald-50 transition-all cursor-pointer group product-card flex flex-col justify-between h-full min-h-[100px] relative overflow-hidden"
                                onclick="addToCart({{ $produk->id }}, '{{ $produk->nama_produk }}', {{ $produk->harga }})">

                                <div
                                    class="absolute -right-4 -top-4 w-12 h-12 bg-emerald-100 rounded-full opacity-0 group-hover:opacity-50 transition-all">
                                </div>

                                <div class="relative z-10">
                                    <h3
                                        class="font-bold text-gray-800 text-sm leading-snug mb-2 group-hover:text-emerald-700 transition-colors line-clamp-3">
                                        {{ $produk->nama_produk }}
                                    </h3>
                                </div>

                                <div
                                    class="relative z-10 flex justify-between items-end mt-auto pt-3 border-t border-dashed border-gray-100">
                                    <p class="text-emerald-600 font-bold text-sm">Rp
                                        {{ number_format($produk->harga, 0, ',', '.') }}
                                    </p>

                                    <div
                                        class="w-6 h-6 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-[420px] shrink-0 h-full">
                <form id="form-belanja" action="{{ route('penarikan.store') }}" method="POST"
                    class="h-full flex flex-col bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden relative">
                    @csrf

                    <div class="p-6 bg-white z-20 shadow-sm shrink-0">
                        <div class="flex justify-between items-end mb-4">
                            <h2 class="font-bold text-xl text-gray-800">Detail Pesanan</h2>
                            <div class="bg-gray-100 px-3 py-1 rounded-full text-xs font-bold text-gray-600">
                                <span id="cart-count">0</span> Item
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 block">Pilih
                                Pembeli (Siswa)</label>
                            <select id="siswa_id" name="siswa_id" class="w-full" required>
                                <option value="">-- Cari Nama Siswa --</option>
                                @foreach ($daftar_siswa as $siswa)
                                    <option value="{{ $siswa->id }}" data-saldo="{{ $siswa->saldo }}">
                                        {{ $siswa->nama_siswa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="saldo-box"
                            class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 text-white shadow-md hidden item-anim relative overflow-hidden">
                            <div
                                class="absolute right-0 top-0 w-24 h-24 bg-white opacity-10 rounded-full -mr-10 -mt-10 blur-xl">
                            </div>
                            <div class="relative z-10">
                                <p class="text-emerald-100 text-xs font-medium mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                    Saldo Tersedia
                                </p>
                                <h3 class="text-3xl font-bold tracking-tight" id="saldo-display">Rp 0</h3>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto px-6 py-2 bg-gray-50 custom-scroll relative"
                        id="cart-scroll-area">
                        <div id="empty-cart"
                            class="flex flex-col items-center justify-center h-full text-center opacity-50 py-10">
                            <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm font-medium">Keranjang masih kosong</p>
                        </div>

                        <div id="cart-items" class="space-y-3 pb-4 pt-2">
                        </div>
                    </div>

                    <div
                        class="p-6 bg-white border-t border-gray-100 shrink-0 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between items-center pt-2">
                                <span class="font-bold text-gray-800 text-lg">Total Tagihan</span>
                                <span class="text-2xl font-bold text-emerald-600" id="grand-total-display">Rp 0</span>
                            </div>
                        </div>

                        <button type="button" onclick="confirmPurchase()"
                            class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-lg shadow-emerald-200 active:scale-[0.98] transition-all flex justify-center items-center gap-2 text-base">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Bayar / Cetak
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 mb-12 item-anim" style="animation-delay: 0.2s;">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <span
                            class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        Riwayat Penarikan Terakhir
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Siswa</th>
                                <th class="px-6 py-4">Barang</th>
                                <th class="px-6 py-4 text-center">Qty</th>
                                <th class="px-6 py-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayat as $item)
                                <tr class="hover:bg-gray-50/80 transition-colors">
                                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                        <div class="font-bold text-gray-700">{{ $item->created_at->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-400">{{ $item->created_at->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800">
                                            {{ $item->siswa->nama_siswa ?? 'Siswa Terhapus' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $item->produk->nama_produk ?? 'Produk Terhapus' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-700">
                                            x {{ $item->jumlah }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-gray-800">
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic bg-gray-50/30">
                                        Belum ada transaksi hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($riwayat->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        let cart = {};

        $(document).ready(function () {
            $('#siswa_id').select2({
                placeholder: "Pilih Siswa...",
                width: '100%',
                dropdownParent: $('#form-belanja')
            }).on('select2:select', function (e) {
                var saldo = $(this).find(':selected').data('saldo');
                $('#saldo-box').removeClass('hidden').addClass('flex');
                $('#saldo-display').text('Rp ' + new Intl.NumberFormat('id-ID').format(saldo));
            });

            $('#search-product').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                $("#product-grid .product-card").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });

        function addToCart(id, name, price) {
            if (cart[id]) {
                cart[id].qty++;
            } else {
                cart[id] = { name: name, price: price, qty: 1 };
            }
            renderCart();
        }

        function updateQty(id, change) {
            if (cart[id]) {
                cart[id].qty += change;
                if (cart[id].qty <= 0) {
                    delete cart[id];
                }
                renderCart();
            }
        }

        function renderCart() {
            const container = $('#cart-items');
            container.empty();
            let total = 0;
            let count = 0;
            let hasItems = false;

            for (const [id, item] of Object.entries(cart)) {
                hasItems = true;
                const subtotal = item.price * item.qty;
                total += subtotal;
                count += 1;

                const html = `
                    <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between item-anim gap-3">
                        <input type="hidden" name="produk_id[]" value="${id}">
                        <input type="hidden" name="jumlah[]" value="${item.qty}">
                        
                        <div class="min-w-0 flex-1">
                            <h4 class="text-sm font-bold text-gray-800 truncate">${item.name}</h4>
                            <p class="text-xs text-gray-500">@ Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                        </div>
                        
                        <div class="flex items-center gap-2 bg-gray-50 rounded-lg p-1 border border-gray-100 shrink-0">
                            <button type="button" onclick="updateQty(${id}, -1)" class="w-6 h-6 rounded bg-white text-gray-600 shadow-sm hover:text-red-500 flex items-center justify-center font-bold">-</button>
                            <span class="text-sm font-bold w-6 text-center text-gray-800">${item.qty}</span>
                            <button type="button" onclick="updateQty(${id}, 1)" class="w-6 h-6 rounded bg-emerald-500 text-white shadow-sm hover:bg-emerald-600 flex items-center justify-center font-bold">+</button>
                        </div>
                    </div>
                `;
                container.append(html);
            }

            if (hasItems) {
                $('#empty-cart').addClass('hidden');
            } else {
                $('#empty-cart').removeClass('hidden');
            }

            const formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            $('#grand-total-display').text(formattedTotal);
            $('#cart-count').text(count);
        }

        function confirmPurchase() {
            let total = 0;
            for (const [id, item] of Object.entries(cart)) total += (item.price * item.qty);

            var siswaId = $('#siswa_id').val();
            var saldoSiswa = $('#siswa_id').find(':selected').data('saldo') || 0;
            var namaSiswa = $('#siswa_id').find(':selected').text().trim();

            if (!siswaId) {
                Swal.fire({ icon: 'warning', title: 'Belum Ada Pembeli', text: 'Mohon pilih nama siswa terlebih dahulu.', confirmButtonColor: '#10b981' });
                return;
            }
            if (total === 0) {
                Swal.fire({ icon: 'warning', title: 'Keranjang Kosong', text: 'Pilih produk di sebelah kiri.', confirmButtonColor: '#10b981' });
                return;
            }
            if (saldoSiswa < total) {
                Swal.fire({
                    icon: 'error',
                    title: 'Saldo Tidak Cukup!',
                    html: `Siswa: <b>${namaSiswa}</b><br>Saldo: Rp ${new Intl.NumberFormat('id-ID').format(saldoSiswa)}<br>Total: Rp ${new Intl.NumberFormat('id-ID').format(total)}`,
                    confirmButtonColor: '#ef4444'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi',
                html: `Total: <b class="text-emerald-600">Rp ${new Intl.NumberFormat('id-ID').format(total)}</b>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Bayar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) $('#form-belanja').submit();
            });
        }

        @if(session('success'))
            Swal.fire({ title: 'Berhasil!', text: "{{ session('success') }}", icon: 'success', timer: 1500, showConfirmButton: false });
        @endif
        @if(session('error'))
            Swal.fire({ title: 'Gagal!', text: "{{ session('error') }}", icon: 'error' });
        @endif
    </script>
</x-admin-layout>