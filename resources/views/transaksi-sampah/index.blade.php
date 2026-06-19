<x-admin-layout>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Custom Select2 Modern */
        .select2-container .select2-selection--single {
            height: 50px !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.75rem !important;
            display: flex;
            align-items: center;
            background-color: #f9fafb;
            transition: all 0.3s ease;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
            right: 15px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #374151 !important;
            padding-left: 16px;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .select2-container--open .select2-selection--single {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
        }

        .select2-dropdown {
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
            overflow: hidden;
            margin-top: 5px;
        }

        /* Custom Scrollbar untuk Riwayat */
        .riwayat-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .riwayat-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .riwayat-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        .riwayat-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    <div class="min-h-screen bg-gray-50/50 p-6">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Setor Sampah</h2>
                <p class="text-gray-500 text-sm mt-1">Input data timbangan sampah siswa secara digital.</p>
            </div>
        </div>

        <div class="flex gap-6 flex-col lg:flex-row h-full items-start">

            <div class="w-full lg:w-2/3">
                <form id="transaksiForm" action="{{ route('transaksi.store') }}" method="POST"
                    class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    @csrf

                    <div class="mb-8 relative">
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                            <span class="bg-emerald-100 text-emerald-600 px-2 py-1 rounded-md mr-2">1</span>
                            Pilih Penabung (Siswa)
                        </label>
                        <select id="siswa_id" name="siswa_id" class="select2-init block w-full" required>
                            <option value="">-- Cari Nama Siswa --</option>
                            @foreach ($daftar_siswa as $siswa)
                                <option value="{{ $siswa->id }}" data-kelas="{{ $siswa->kelas }}">
                                    {{ $siswa->nama_siswa }}
                                </option>
                            @endforeach
                        </select>

                        <div id="siswa-info"
                            class="hidden mt-4 p-4 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-center gap-4 transition-all duration-300">
                            <div
                                class="w-12 h-12 rounded-full bg-emerald-200 flex items-center justify-center text-emerald-700 font-bold text-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-base font-bold text-gray-800" id="info-nama">Nama Siswa</p>
                                <p class="text-sm text-gray-600">Kelas <span id="info-kelas"
                                        class="font-semibold">-</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-4 uppercase tracking-wide">
                            <span class="bg-emerald-100 text-emerald-600 px-2 py-1 rounded-md mr-2">2</span>
                            Input Item Sampah
                        </label>

                        <div id="input-container" class="space-y-4">
                            <div
                                class="input-row bg-gray-50 p-5 rounded-2xl border border-gray-200 relative transition-all hover:border-emerald-300 hover:shadow-md">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">

                                    <div class="md:col-span-7">
                                        <label class="block text-xs font-bold text-gray-400 mb-1 ml-1">Kategori
                                            Sampah</label>
                                        <select name="jenis_sampah_id[]" class="select2-sampah block w-full" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            @foreach ($daftar_jenis_sampah as $jenis)
                                                <option value="{{ $jenis->id }}">
                                                    {{ $jenis->nama_jenis }} — Rp
                                                    {{ number_format($jenis->harga_per_kg, 0, ',', '.') }}/kg
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="md:col-span-4">
                                        <label class="block text-xs font-bold text-gray-400 mb-1 ml-1">Berat
                                            (Kg)</label>
                                        <div class="relative">
                                            <input type="number" step="0.01" name="berat[]"
                                                class="block w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 py-3 pr-10 font-bold text-gray-700 text-lg"
                                                placeholder="0.0" required>
                                            <span
                                                class="absolute right-4 top-3.5 text-gray-400 text-sm font-medium">Kg</span>
                                        </div>
                                    </div>

                                    <div class="md:col-span-1 flex justify-center">
                                        <button type="button"
                                            class="delete-row-btn w-12 h-12 rounded-xl bg-white border border-gray-200 text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50 flex items-center justify-center transition-all shadow-sm">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add-row-btn"
                            class="mt-4 w-full py-3 border-2 border-dashed border-emerald-300 rounded-2xl text-emerald-600 font-bold hover:bg-emerald-50 hover:border-emerald-400 transition-all flex items-center justify-center gap-2 group">
                            <div
                                class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            Tambah Item Lain
                        </button>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <button type="button" onclick="submitForm()"
                            class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold shadow-lg shadow-emerald-200 active:scale-[0.98] transition-all flex justify-center items-center gap-2 text-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>

            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col h-[600px] sticky top-6">

                    <div class="p-6 border-b border-gray-100 bg-white rounded-t-3xl z-10">
                        <h3 class="font-bold text-gray-800 text-xl flex items-center gap-2">
                            <span class="w-1.5 h-6 bg-emerald-500 rounded-full"></span>
                            Riwayat Terakhir
                        </h3>
                        <p class="text-xs text-gray-400 mt-1 ml-3.5">Log transaksi terbaru hari ini</p>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 riwayat-scroll space-y-3">
                        @forelse ($riwayat_transaksi as $transaksi)
                            <div
                                class="flex items-center gap-3 p-3 rounded-2xl bg-gray-50 border border-transparent hover:border-emerald-200 transition-all group">
                                <div
                                    class="w-10 h-10 rounded-full bg-white border border-gray-100 flex items-center justify-center text-emerald-600 font-bold text-xs shadow-sm shrink-0">
                                    {{ strtoupper(substr($transaksi->siswa->nama_siswa ?? 'NA', 0, 2)) }}
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-0.5">
                                        <h4 class="text-xs font-bold text-gray-800 truncate pr-2 max-w-[120px]"
                                            title="{{ $transaksi->siswa->nama_siswa }}">
                                            {{ $transaksi->siswa->nama_siswa ?? 'Siswa' }}
                                        </h4>
                                        <span
                                            class="text-[10px] font-bold text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded">
                                            +Rp{{ number_format($transaksi->total_harga / 1000, 0) }}k
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-gray-500 truncate">
                                        {{ $transaksi->jenisSampah->nama_jenis }} ({{ $transaksi->berat }} kg)
                                    </p>
                                    <p class="text-[9px] text-gray-400 mt-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $transaksi->created_at->diffForHumans() }}
                                    </p>
                                </div>

                                <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    {{-- <button type="submit"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 transition-colors"
                                        onclick="return confirm('Hapus transaksi ini?')" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button> --}}
                                </form>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center h-full text-center py-10 opacity-50">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-400">Belum ada transaksi.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="p-4 border-t border-gray-100 bg-gray-50/50 rounded-b-3xl text-center">
                        <a href="{{ route('laporan.index') }}"
                            class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline uppercase tracking-wide">Lihat
                            Semua Laporan →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {

            // 1. Init Select2 Siswa
            $('#siswa_id').select2({
                placeholder: "Ketik nama siswa...",
                allowClear: true,
                width: '100%'
            }).on('select2:select', function (e) {
                let data = e.params.data;
                let element = $(data.element);
                let kelas = element.data('kelas');

                $('#info-nama').text(data.text);
                $('#info-kelas').text(kelas ? kelas : '-');
                $('#siswa-info').removeClass('hidden').addClass('flex item-anim');
            }).on('select2:clear', function () {
                $('#siswa-info').addClass('hidden').removeClass('flex');
            });

            // 2. Fungsi Init Select2 Sampah
            function initWasteSelect2(element) {
                $(element).select2({
                    placeholder: "Cari jenis sampah...",
                    width: '100%'
                });
            }
            initWasteSelect2('.select2-sampah');

            // 3. Logic Tambah Baris (FIXED CLONE)
            $('#add-row-btn').click(function () {
                let originalRow = $('.input-row').first();
                let newRow = originalRow.clone();

                // BERSIHKAN ATRIBUT SELECT2
                newRow.find('.select2-container').remove();
                let newSelect = newRow.find('select');
                newSelect.val(null).trigger('change');
                newSelect.removeClass('select2-hidden-accessible').removeAttr('data-select2-id tabindex aria-hidden id');
                newSelect.find('option').removeAttr('data-select2-id'); // PENTING!

                // Reset Input Lain
                newRow.find('input[name="berat[]"]').val('').removeClass('border-red-500 ring-1 ring-red-500');

                // Append & Re-init
                $('#input-container').append(newRow);
                initWasteSelect2(newSelect);
                newRow[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            // 4. Hapus Baris
            $(document).on('click', '.delete-row-btn', function () {
                if ($('.input-row').length > 1) {
                    $(this).closest('.input-row').fadeOut(200, function () { $(this).remove(); });
                } else {
                    Swal.fire({ icon: 'warning', title: 'Ups!', text: 'Minimal satu item.', confirmButtonColor: '#10b981' });
                }
            });
        });

        // 5. Submit Validation
        function submitForm() {
            const siswaId = $('#siswa_id').val();
            let isValid = true;

            if (!siswaId) isValid = false;
            $('input[name="berat[]"]').each(function () { if ($(this).val() <= 0) isValid = false; });
            $('select[name="jenis_sampah_id[]"]').each(function () { if (!$(this).val()) isValid = false; });

            if (!isValid) {
                Swal.fire({ icon: 'error', title: 'Data Belum Lengkap', text: 'Cek kembali siswa dan berat sampah.', confirmButtonColor: '#ef4444' });
            } else {
                Swal.fire({ title: 'Menyimpan...', timer: 1000, didOpen: () => { Swal.showLoading(); } }).then(() => {
                    document.getElementById('transaksiForm').submit();
                });
            }
        }

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", confirmButtonColor: '#10b981', timer: 2000 });
        @endif
    </script>
</x-admin-layout>