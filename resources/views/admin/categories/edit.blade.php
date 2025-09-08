@extends('admin.layout')

@section('title', 'Edit Kategori')

@section('content')
    <div class="bg-white shadow rounded-lg p-6 max-w-md">
        <h2 class="text-xl font-bold mb-4">Edit Kategori</h2>
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="w-full border rounded px-3 py-2 focus:ring focus:ring-indigo-300" required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Update
            </button>
            <a href="{{ route('admin.categories.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
        </form>
    </div>
@endsection
