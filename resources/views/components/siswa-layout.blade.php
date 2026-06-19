<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Siswa</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white border-b border-gray-100 shadow-sm" x-data="{ open: false }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">

                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('siswa.home') }}" class="flex items-center gap-2">
                            <img src="{{ asset('storage/logo/logo-sekolah.png') }}" alt="Logo"
                                class="h-10 w-10 object-contain">

                            <div class="flex flex-col">
                                <span class="text-lg font-bold text-gray-800 leading-tight">Bank Sampah</span>
                                <span class="text-xs text-green-600 font-semibold">SDN 1 Candisari</span>
                            </div>
                        </a>
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-8">
                        <a href="{{ route('siswa.home') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('siswa.home') ? 'border-green-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300' }}">
                            Home
                        </a>
                        <a href="{{ route('siswa.transaksi') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('siswa.transaksi') ? 'border-green-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300' }}">
                            Transaksi
                        </a>
                        <a href="{{ route('siswa.edukasi') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('siswa.edukasi') ? 'border-green-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300' }}">
                            Edukasi
                        </a>
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <span class="inline-flex rounded-md">
                            <div
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">

                                @if(Auth::guard('siswa')->user()->foto)
                                    <img src="{{ asset('storage/' . Auth::guard('siswa')->user()->foto) }}"
                                        class="h-8 w-8 rounded-full object-cover mr-2 border border-gray-200">
                                @else
                                    <svg class="h-6 w-6 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                @endif

                                <span class="font-semibold">{{ Auth::guard('siswa')->user()->nama_siswa }}</span>

                                <form method="POST" action="{{ route('siswa.logout') }}" class="ml-4">
                                    @csrf
                                    <button type="submit"
                                        class="text-sm text-red-500 hover:text-red-700 font-medium transition-colors">
                                        (Keluar)
                                    </button>
                                </form>
                            </div>
                        </span>
                    </div>

                    <div class="-mr-2 flex items-center sm:hidden">
                        <button id="mobile-menu-button" type="button"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path id="menu-icon" class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div id="mobile-menu" class="hidden sm:hidden bg-white border-t border-gray-200">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('siswa.home') }}"
                        class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ request()->routeIs('siswa.home') ? 'border-green-500 text-green-700 bg-green-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }}">
                        Home
                    </a>
                    <a href="{{ route('siswa.transaksi') }}"
                        class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ request()->routeIs('siswa.transaksi') ? 'border-green-500 text-green-700 bg-green-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }}">
                        Transaksi
                    </a>
                    <a href="{{ route('siswa.edukasi') }}"
                        class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ request()->routeIs('siswa.edukasi') ? 'border-green-500 text-green-700 bg-green-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }}">
                        Edukasi
                    </a>
                </div>

                <div class="pt-4 pb-4 border-t border-gray-200">
                    <div class="flex items-center px-4">
                        <div class="flex-shrink-0">
                            @if(Auth::guard('siswa')->user()->foto)
                                <img src="{{ asset('storage/' . Auth::guard('siswa')->user()->foto) }}"
                                    class="h-10 w-10 rounded-full object-cover border border-gray-200">
                            @else
                                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="ml-3">
                            <div class="font-medium text-base text-gray-800">
                                {{ Auth::guard('siswa')->user()->nama_siswa }}</div>
                            <div class="font-medium text-sm text-gray-500">
                                {{ Auth::guard('siswa')->user()->email ?? 'Siswa' }}</div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <form method="POST" action="{{ route('siswa.logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-red-600 hover:text-red-800 hover:bg-red-50 hover:border-red-300 transition duration-150 ease-in-out">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function () {
            var menu = document.getElementById('mobile-menu');
            var iconMenu = document.getElementById('menu-icon');
            var iconClose = document.getElementById('close-icon');

            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                iconMenu.classList.add('hidden');
                iconClose.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            }
        });
    </script>
</body>

</html>