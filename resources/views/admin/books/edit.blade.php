@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Edit Buku</h1>

        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="book_code" class="block text-sm font-medium">Kode Buku</label>
                <input type="text" name="book_code" id="book_code" value="{{ old('book_code', $book->book_code) }}"
                    class="w-full border-gray-300 rounded px-3 py-2" required>
                @error('book_code')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium">Judul Buku</label>
                <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}"
                    class="w-full border-gray-300 rounded px-3 py-2" required>
            </div>

            <div>
                <label for="author" class="block text-sm font-medium">Penulis</label>
                <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}"
                    class="w-full border-gray-300 rounded px-3 py-2" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="isbn" class="block text-sm font-medium">ISBN</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                        class="w-full border-gray-300 rounded px-3 py-2">
                </div>
                <div>
                    <label for="year" class="block text-sm font-medium">Tahun</label>
                    <input type="number" name="year" id="year" value="{{ old('year', $book->year) }}"
                        class="w-full border-gray-300 rounded px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium">Kategori</label>
                    <select name="category_id" id="category_id" class="w-full border-gray-300 rounded px-3 py-2" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="shelf_id" class="block text-sm font-medium">Rak Buku</label>
                    <select name="shelf_id" id="shelf_id" class="w-full border-gray-300 rounded px-3 py-2" required>
                        <option value="">-- Pilih Rak --</option>
                        @foreach ($shelves as $shelf)
                            <option value="{{ $shelf->id }}"
                                {{ old('shelf_id', $book->shelf_id) == $shelf->id ? 'selected' : '' }}>
                                {{ $shelf->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="stock" class="block text-sm font-medium">Stok</label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}"
                    class="w-full border-gray-300 rounded px-3 py-2" min="0" required>
            </div>

            <div>
                <label for="cover_path" class="block text-sm font-medium">Cover Buku</label>
                <input type="file" name="cover_path" id="cover_path" class="w-full border-gray-300 rounded px-3 py-2">
                @if ($book->cover_path)
                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="cover" class="h-24 mt-2 rounded border">
                @endif
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full border-gray-300 rounded px-3 py-2">{{ old('description', $book->description) }}</textarea>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('admin.books.index') }}"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>
@endsection
