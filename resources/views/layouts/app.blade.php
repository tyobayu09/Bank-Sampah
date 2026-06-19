<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="flex h-screen bg-gray-100">

        <aside class="w-64 bg-white border-r flex flex-col">

            <div class="h-16 flex items-center justify-center border-b">
                <h1 class="text-3xl font-bold text-gray-800">Logo</h1>
            </div>

            <div class="p-4 border-b">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-block h-10 w-10 rounded-full overflow-hidden bg-gray-200 p-1">
                            <svg class="h-full w-full text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">Administrator</p>
                        <div class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5"></span>
                            <span class="text-xs font-medium text-gray-500">Online</span>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="flex-1 py-4 overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-6 py-3 {{ request()->routeIs('dashboard') ? 'text-gray-900 bg-gray-100 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10 0h3a1 1 0 001-1V10M9 21h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('siswa.index') }}"
                    class="flex items-center px-6 py-3 {{ request()->routeIs('siswa.index*') ? 'text-gray-900 bg-gray-100 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Manajemen Siswa
                </a>

                <a href="{{ route('transaksi.index') }}"
                    class="flex items-center px-6 py-3 {{ request()->routeIs('transaksi.index*') ? 'text-gray-900 bg-gray-100 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2.586a8.498 8.498 0 01-15.356-2.586m0 0V4m0 0h5.356M4 11h.582m15.356 2.586a8.498 8.498 0 01-15.356-2.586m0 0V11m0 0h5.356" />
                    </svg>
                    Transaksi Sampah
                </a>

                <a href="{{ route('laporan.index') }}"
                    class="flex items-center px-6 py-3 {{ request()->routeIs('laporan.index*') ? 'text-gray-900 bg-gray-100 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Laporan Keuangan
                </a>
            </nav>

            <div class="border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center px-6 py-4 text-gray-600 hover:bg-gray-50">
                        <svg class="h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </a>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">

            <header class="h-16 bg-white border-b flex items-center justify-end px-6">
                <div class="flex items-center">
                    <span class="mr-3 font-medium">Admin</span>
                    <span class="inline-block h-8 w-8 rounded-full overflow-hidden bg-gray-200 p-0.5">
                        <svg class="h-full w-full text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </span>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto">

                {{ $slot }}

            </main>
        </div>
    </div>
</body>

</html>