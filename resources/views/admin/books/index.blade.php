@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Daftar Buku</h1>
            <a href="{{ route('admin.books.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Tambah Buku
            </a>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('admin.books.index') }}" class="mb-4 flex flex-wrap gap-2 items-center">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari kode, judul, penulis, ISBN..." class="border rounded px-3 py-2 w-64">

            <select name="category_id" class="border rounded px-3 py-2">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filter</button>
            <a href="{{ route('admin.books.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Reset</a>
            <a href="{{ route('admin.dashboard') }}"
                class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali ke Dashboard</a>

        </form>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 border">Kode Buku</th>
                        <th class="px-4 py-2 border">Judul</th>
                        <th class="px-4 py-2 border">Penulis</th>
                        <th class="px-4 py-2 border">Kategori</th>
                        <th class="px-4 py-2 border">Rak</th>
                        <th class="px-4 py-2 border">Stok</th>
                        <th class="px-4 py-2 border">ISBN</th>
                        <th class="px-4 py-2 border">Tahun</th>
                        <th class="px-4 py-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $book->book_code }}</td>
                            <td class="px-4 py-2 border">{{ $book->title }}</td>
                            <td class="px-4 py-2 border">{{ $book->author }}</td>
                            <td class="px-4 py-2 border">{{ $book->category->name ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $book->shelf->name ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $book->stock }}</td>
                            <td class="px-4 py-2 border">{{ $book->isbn }}</td>
                            <td class="px-4 py-2 border">{{ $book->year }}</td>
                            <td class="px-4 py-2 border text-center space-x-2">
                                <a href="{{ route('admin.books.edit', $book->id) }}"
                                    class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                        class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-2 border text-center text-gray-500">Belum ada buku</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $books->withQueryString()->links() }}
        </div>
    </div>
@endsection
