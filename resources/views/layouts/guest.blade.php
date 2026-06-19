<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bank Sampah') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-green-100 dark:bg-gray-800">
        {{-- Ini adalah tempat logo Bank Sampah Anda --}}
        <div>
            <a href="/">
                <svg class="w-20 h-20 text-green-600" fill="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M21.321 8.681l-3.321-3.321-3.321 3.321 1.414 1.414 1.144-1.144v3.069c0 1.213-.653 2.31-1.688 2.872l-3.214 1.724-3.214-1.724c-1.034-.562-1.688-1.659-1.688-2.872v-3.069l1.144 1.144 1.414-1.414-3.321-3.321-3.321 3.321 1.414 1.414 1.144-1.144v3.069c0 2.247 1.442 4.254 3.543 5.09v3.231l-1.144-1.144-1.414 1.414 3.321 3.321 3.321-3.321-1.414-1.414-1.144 1.144v-3.231c2.101-.836 3.543-2.843 3.543-5.09v-3.069l1.144 1.144 1.414-1.414z" />
                </svg>
            </a>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-gray-900 shadow-xl overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>

</html>