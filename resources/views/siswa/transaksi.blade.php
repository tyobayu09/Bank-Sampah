<x-siswa-layout>
    <div class="max-w-6xl mx-auto px-6">

        {{-- TITLE --}}
        <div class="text-center mb-10">
            <h2 class="text-4xl font-extrabold text-green-700 tracking-wide drop-shadow">
                📄 Riwayat Transaksi
            </h2>
            <p class="text-gray-600 mt-1">
                Semua catatan setoran & penarikan saldo Anda tersimpan rapi di sini.
            </p>
        </div>

        {{-- CARD --}}
        <div class="bg-white rounded-3xl shadow-xl border border-green-100 p-8">

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gradient-to-r from-green-600 to-emerald-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase">Keterangan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($riwayat as $transaksi)
                            <tr class="hover:bg-green-50 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-medium">
                                    {{ $transaksi->keterangan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                    @if ($transaksi->jumlah > 0)
                                        <span class="text-green-600 bg-green-100 py-1 px-3 rounded-full">
                                            + Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-red-600 bg-red-100 py-1 px-3 rounded-full">
                                            - Rp {{ number_format(abs($transaksi->jumlah), 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-8 text-gray-500 italic">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FOOT NOTE --}}
        <div class="text-center mt-6 text-gray-500 text-sm">
            💡 Transaksi positif berarti setoran sampah, negatif berarti penarikan saldo / pembelian.
        </div>

    </div>
</x-siswa-layout>