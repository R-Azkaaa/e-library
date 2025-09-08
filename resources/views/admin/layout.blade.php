@extends('layouts.app')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ config('app.name', 'Perpustakaan Digital') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow-md">
            <div class="p-4 text-lg font-bold border-b">
                📚 Admin Panel
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">🏠
                    Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">📂
                    Kategori</a>
                <a href="{{ route('admin.shelves.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">🗄️ Rak
                    Buku</a>
                <a href="{{ route('admin.books.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">📘 Buku</a>
                <a href="{{ route('admin.loans.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">📑
                    Peminjaman</a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1">
            {{-- Navbar --}}
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold">@yield('title')</h1>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline">Logout</button>
                </form>
            </header>

            {{-- Content --}}
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
