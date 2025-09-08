@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto p-6">

        {{-- Search Bar --}}
        <div class="mb-10">
            <form action="{{ route('books.index') }}" method="GET" class="flex">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari buku berdasarkan judul..."
                    class="w-full border-gray-300 rounded-l-lg shadow focus:ring-2 focus:ring-indigo-400 px-4 py-2 text-gray-700">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-r-lg font-medium transition">
                    Cari
                </button>
            </form>
        </div>

        {{-- Daftar Kategori --}}
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">📂 Kategori Buku</h2>

        @if ($categories->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                        class="bg-white shadow-md rounded-xl p-5 text-center hover:shadow-xl hover:-translate-y-1 transform transition duration-300 ease-in-out">
                        <div class="text-lg font-semibold text-indigo-600">{{ $category->name }}</div>
                        <div class="text-sm text-gray-500 mt-2">
                            {{ $category->books_count }} buku
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="p-6 bg-white rounded-xl shadow text-center text-gray-500">
                Belum ada kategori buku.
            </div>
        @endif
    </div>
@endsection
