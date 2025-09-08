<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">

        {{-- Navbar --}}
        <nav class="bg-white shadow-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">

                    {{-- Logo --}}
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <span class="text-2xl">📚</span>
                        <span class="text-lg font-bold text-gray-700">Perpustakaan Digital</span>
                    </a>

                    {{-- Search --}}
                    <form action="{{ route('books.index') }}" method="GET" class="hidden md:flex">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                            class="px-3 py-2 border rounded-l-md w-64 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">
                            Cari
                        </button>
                    </form>

                    {{-- Login --}}
                    <a href="{{ route('login') }}" class="ml-4 text-sm font-medium text-blue-600 hover:text-blue-800">
                        Login Admin
                    </a>
                </div>
            </div>
        </nav>

        {{-- Header opsional --}}
        @hasSection('header')
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('header')
                </div>
            </header>
        @endif

        {{-- Konten halaman --}}
        <main class="py-6">
            @yield('content')
        </main>
    </div>
</body>

</html>
