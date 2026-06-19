<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 2cm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-white text-gray-900 font-sans p-8" onload="window.print()">

    <div class="max-w-4xl mx-auto mb-6 no-print">
        <a href="{{ route('laporan.index') }}"
            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <div class="max-w-4xl mx-auto border border-white print:border-none">

        <div class="flex items-center justify-between border-b-4 border-double border-gray-800 pb-4 mb-6">
            <div class="w-24 h-24 flex items-center justify-center">
                {{-- Ganti 'images/logo.png' dengan path logo Anda yang benar --}}
                <img src="{{ asset('storage/logo/logo-sekolah.png') }}" alt="Logo" class="w-full h-auto object-contain">
            </div>

            <div class="text-center flex-1 px-4">
                <h1 class="text-2xl font-bold uppercase tracking-wide">BANK SAMPAH SEKOLAH</h1>
                <h2 class="text-xl font-semibold uppercase">SDN 1 CANDISARI</h2>
                <p class="text-sm text-gray-600 mt-1"> Jl. Cungkup No. 01, Kec. Sambeng, Kab. Lamongan, Prov. Jawa
                    Timur.</p>
                <p class="text-sm text-gray-600">Email: sdn1candisari@gmail.com | NPSN: 20506046</p>
            </div>

            <div class="w-24"></div>
        </div>

        <div class="text-center mb-6">
            <h3 class="text-lg font-bold underline uppercase">Laporan Transaksi Keuangan</h3>
            @if($startDate && $endDate)
                <p class="text-sm text-gray-600 mt-1">
                    Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
                    s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
                </p>
            @else
                <p class="text-sm text-gray-600 mt-1">Periode: Semua Riwayat</p>
            @endif
        </div>

        <table class="w-full text-sm border-collapse border border-gray-800">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border border-gray-800 px-3 py-2 text-center w-12">No</th>
                    <th class="border border-gray-800 px-3 py-2 text-left">Tanggal</th>
                    <th class="border border-gray-800 px-3 py-2 text-left">Pelaku</th>
                    <th class="border border-gray-800 px-3 py-2 text-left">Keterangan</th>
                    <th class="border border-gray-800 px-3 py-2 text-center">Arus</th>
                    <th class="border border-gray-800 px-3 py-2 text-right">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $index => $row)
                    <tr class="{{ $loop->iteration % 2 == 0 ? 'bg-gray-50' : '' }}">
                        <td class="border border-gray-800 px-3 py-2 text-center">{{ $loop->iteration }}</td>
                        <td class="border border-gray-800 px-3 py-2">
                            {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}
                        </td>
                        <td class="border border-gray-800 px-3 py-2 font-medium uppercase text-xs">{{ $row->pelaku }}</td>
                        <td class="border border-gray-800 px-3 py-2">{{ $row->keterangan }}</td>
                        <td class="border border-gray-800 px-3 py-2 text-center uppercase text-xs">
                            {{ str_replace('_', ' ', $row->arus) }}
                        </td>
                        <td class="border border-gray-800 px-3 py-2 text-right">
                            {{ number_format($row->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-gray-800 px-3 py-6 text-center italic text-gray-500">
                            Tidak ada data transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            {{-- Optional: Footer Total (Hanya jika perlu menjumlahkan semua nominal, hati-hati krn ada arus
            keluar/masuk) --}}
        </table>

        <div class="flex justify-between mt-12 px-8">
            <div class="text-center">
                <p class="mb-20">Mengetahui,<br>Kepala Sekolah</p>
                <p class="font-bold underline">Nama Kepala Sekolah</p>

            </div>

            <div class="text-center">
                <p class="mb-20">
                    Lamongan, {{ now()->translatedFormat('d F Y') }}<br>
                    Pengelola Bank Sampah
                </p>
                <p class="font-bold underline">{{ Auth::user()->name ?? 'Administrator' }}</p>
            </div>
        </div>

    </div>
</body>

</html>