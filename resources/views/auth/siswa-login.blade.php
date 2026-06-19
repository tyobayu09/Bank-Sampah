<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Siswa - Bank Sampah</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-green-50">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div class="mb-6">
            <a href="/" class="flex flex-col items-center gap-2">
                <svg class="w-20 h-20 text-green-600" fill="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M21.321 8.681l-3.321-3.321-3.321 3.321 1.414 1.414 1.144-1.144v3.069c0 1.213-.653 2.31-1.688 2.872l-3.214 1.724-3.214-1.724c-1.034-.562-1.688-1.659-1.688-2.872v-3.069l1.144 1.144 1.414-1.414-3.321-3.321-3.321 3.321 1.414 1.414 1.144-1.144v-3.231c2.101-.836 3.543-2.843 3.543-5.09v-3.069l1.144 1.144 1.414-1.414z" />
                </svg>
                <span class="text-2xl font-bold text-gray-800">Bank Sampah Siswa</span>
            </a>
        </div>

        <div
            class="w-full sm:max-w-md mt-2 px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg border border-gray-100">

            <h2 class="text-center text-2xl font-bold text-gray-700 mb-6">Login Siswa</h2>

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <ul class="list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('siswa.login.submit') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="nama_siswa" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa') }}"
                            class="block w-full pl-10 sm:text-sm border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                            required autofocus placeholder="Masukkan Nama Lengkap">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Masukkan nama persis sesuai data di sekolah.</p>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password (NIPD)</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password"
                            class="block w-full pl-10 sm:text-sm border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                            required placeholder="Masukkan NISN sebagai password">
                    </div>
                </div>

                <div class="flex items-center justify-between mt-4">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        Masuk Sekarang
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="/" class="text-sm text-gray-500 hover:text-green-600 hover:underline">
                        &larr; Kembali ke Beranda
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>