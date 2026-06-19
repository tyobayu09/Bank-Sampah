<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Custom Scrollbar untuk Sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-[#F3F4F6]">
    <div class="flex h-screen overflow-hidden">

        <aside
            class="w-64 bg-gradient-to-b from-[#10b981] to-[#0d9488] text-white flex flex-col transition-all duration-300 ease-in-out shadow-xl z-20 relative">

            <div class="h-20 flex items-center px-6 shrink-0 border-b border-white/10">
                <img src="{{ asset('storage/logo/logo-sekolah.png') }}" alt="Logo"
                    class="w-10 h-10 mr-3 object-contain bg-white rounded-full p-1 shadow-md">
                <div>
                    <h1 class="text-xl font-bold text-white tracking-wide leading-none">BANK SAMPAH</h1>
                    <span class="text-[10px] text-emerald-100 block opacity-90 mt-1">SDN 1 Candisari</span>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar py-6" x-data="{ 
                    openGroup: '{{ request()->routeIs('produk.*') || request()->routeIs('penarikan.*') || request()->routeIs('restok.*') ? 'koperasi' : (request()->routeIs('jenis-sampah.*') || request()->routeIs('transaksi.*') || request()->routeIs('penjualan.*') ? 'sampah' : '') }}',
                    toggle(group) { 
                        this.openGroup = this.openGroup === group ? null : group 
                    } 
                 }">

                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-white text-emerald-600 shadow-lg font-bold' : 'text-white hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="h-5 w-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-emerald-100 group-hover:text-white' }}"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10 0h3a1 1 0 001-1V10M9 21h6" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('siswa.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('siswa.*') ? 'bg-white text-emerald-600 shadow-lg font-bold' : 'text-white hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="h-5 w-5 mr-3 {{ request()->routeIs('siswa.*') ? 'text-emerald-600' : 'text-emerald-100 group-hover:text-white' }}"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Data Siswa</span>
                </a>

                <div>
                    <button @click="toggle('koperasi')"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-white hover:bg-white/10 focus:outline-none transition-all hover:translate-x-1"
                        :class="{ 'bg-white/10': openGroup === 'koperasi' }">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 mr-3 text-emerald-100" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <span>Koperasi</span>
                        </div>
                        <svg class="h-4 w-4 transition-transform duration-200 text-emerald-100"
                            :class="{ 'rotate-180': openGroup === 'koperasi' }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="openGroup === 'koperasi'" x-collapse x-cloak class="mt-2 space-y-1 px-2 mb-2">
                        <a href="{{ route('produk.index') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('produk.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Data Barang
                        </a>
                        <a href="{{ route('restok.index') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('restok.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Belanja Stok
                        </a>
                        <a href="{{ route('penarikan.create') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('penarikan.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Kasir / Belanja
                        </a>
                    </div>
                </div>

                <div>
                    <button @click="toggle('sampah')"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-white hover:bg-white/10 focus:outline-none transition-all hover:translate-x-1"
                        :class="{ 'bg-white/10': openGroup === 'sampah' }">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 mr-3 text-emerald-100" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            <span>Bank Sampah</span>
                        </div>
                        <svg class="h-4 w-4 transition-transform duration-200 text-emerald-100"
                            :class="{ 'rotate-180': openGroup === 'sampah' }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="openGroup === 'sampah'" x-collapse x-cloak class="mt-2 space-y-1 px-2 mb-2">
                        <a href="{{ route('jenis-sampah.index') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('jenis-sampah.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Jenis & Harga
                        </a>
                        <a href="{{ route('transaksi.index') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('transaksi.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Setor Sampah
                        </a>
                        <a href="{{ route('penjualan.index') }}"
                            class="flex items-center pl-12 pr-4 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('penjualan.*') ? 'bg-white/20 text-white font-bold' : 'text-emerald-50 hover:text-white hover:bg-white/10' }}">
                            Jual ke Pengepul
                        </a>
                    </div>
                </div>

                <a href="{{ route('laporan.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('laporan.*') ? 'bg-white text-emerald-600 shadow-lg font-bold' : 'text-white hover:bg-white/10 hover:translate-x-1' }}">
                    <svg class="h-5 w-5 mr-3 {{ request()->routeIs('laporan.*') ? 'text-emerald-600' : 'text-emerald-100 group-hover:text-white' }}"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan</span>
                </a>

            </nav>

            <div class="p-4 border-t border-white/10 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center px-4 py-3 text-white hover:bg-red-500/20 rounded-xl transition-colors">
                        <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </a>
                </form>
            </div>

        </aside>

        <div class="flex-1 flex flex-col overflow-hidden bg-[#F8F9FA]">

            <header class="h-16 bg-white flex items-center justify-end px-8 shadow-sm z-10">
                <div class="flex items-center space-x-4">
                    <div class="text-right hidden md:block">
                        <div class="text-sm font-bold text-gray-750">Admin</div>
                        {{-- <div class="text-xs text-gray-400">Selamat Datang</div> --}}
                    </div>

                    <div
                        class="h-9 w-9 rounded-full bg-gradient-to-tr from-green-400 to-emerald-600 p-0.5 shadow-md hover:shadow-lg transition-shadow cursor-pointer">
                        <div
                            class="h-full w-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                            <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 md:p-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>